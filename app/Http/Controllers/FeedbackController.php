<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Feedback;
use App\Models\User;
use App\Models\Department;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cookie;
use Carbon\Carbon;
use App\Exports\FeedbackReportExport;
use Maatwebsite\Excel\Facades\Excel;

class FeedbackController extends Controller
{
    public function __construct()
    {

        $this->setLocale();
    }

    private function setLocale()
    {
        // First check if there's a language in the session (from the switcher)
        if (session()->has('locale')) {
            $preferredLang = session('locale');
        } else {
            // Then check cookie
            $preferredLang = request()->cookie('preferred_language');
        }

        if (in_array($preferredLang, ['en', 'am', 'so', 'om'])) {
            app()->setLocale($preferredLang);
            session(['locale' => $preferredLang]); // Store in session too
        } else {
            // Optional: Set based on browser language
            $browserLang = substr(request()->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);
            if (in_array($browserLang, ['am', 'so', 'om'])) {
                app()->setLocale($browserLang);
                session(['locale' => $browserLang]);
            } else {
                app()->setLocale('en'); // default
                session(['locale' => 'en']);
            }
        }
    }
    public function index($encrypted_code)
    {
        try {
            $employee_code = Crypt::decryptString($encrypted_code);

            // Eager load the department relationship
            $employee = Employee::with('department')
                ->where('employee_code', $employee_code)
                ->firstOrFail();

            $averageRating = Feedback::where('employee_code', $employee_code)->avg('rate');

            // Check if this device has already submitted feedback this week
            $deviceIdentifier = $this->getDeviceIdentifier();
            $hasSubmittedThisWeek = $this->hasSubmittedThisWeek($employee_code, $deviceIdentifier);

            return view('feedback.index', compact('employee', 'averageRating', 'encrypted_code', 'hasSubmittedThisWeek'));
        } catch (\Throwable $e) {
            abort(403, 'Invalid QR code or access denied.');
        }
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_code' => 'required|exists:employees,employee_code',
            'reviewer' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^\+?[0-9]{10,15}$/'],
            'feedback' => 'required|string',
            'rate' => 'required|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $employee_code = $request->employee_code;
        $deviceIdentifier = $this->getDeviceIdentifier();

        // Enhanced rate limiting check
        if ($this->hasSubmittedThisWeek($employee_code, $deviceIdentifier)) {
            return back()
                ->withErrors(['error' => 'You can only give feedback to this employee once per week from this device.'])
                ->withInput();
        }

        // Save feedback
        $feedback = Feedback::create([
            'employee_code' => $employee_code,
            'reviewer' => $request->reviewer,
            'phone' => $request->phone,
            'feedback' => $request->feedback,
            'rate' => $request->rate,
            'device_id' => $deviceIdentifier,
        ]);

        // Store device identifier in session
        session(['device_id' => $deviceIdentifier]);

        /**
         *  Notify HR users about new feedback
         */
        try {
            $hrDepartment = Department::where('name', 'HR')->first();

            if ($hrDepartment) {
                // All users linked to HR department
                $hrUsers = User::whereHas('employee', function ($query) use ($hrDepartment) {
                    $query->where('department_id', $hrDepartment->id);
                })->get();

                $recipientIds = $hrUsers->pluck('id')->toArray();

                foreach ($recipientIds as $recipientId) {
                    Notification::create([
                        'sender_id' => auth()->id(), // null if guest
                        'recipient_id' => $recipientId,
                        'type' => 'Feedback',
                        'title' => 'New Employee Feedback Submitted',
                        'message' => "A new feedback has been submitted for employee code {$employee_code}.",
                        'url' => route('feedback.show', ['id' => $feedback->id]),

                        'status' => 'unread',
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to notify HR: ' . $e->getMessage());
        }

        return redirect()
            ->route('feedback.index', Crypt::encryptString($employee_code))
            ->with('success', __('feedback.success'));
    }

    /**
     * Generate a unique device identifier using multiple factors
     */
    private function getDeviceIdentifier()
    {
        // Combine multiple factors to create a more reliable device identifier
        $factors = [
            request()->ip(),
            request()->header('User-Agent'),
            request()->cookie('laravel_session'),
            session()->getId(),
        ];

        // Create a hash from all factors
        $deviceHash = md5(implode('|', array_filter($factors)));

        return $deviceHash;
    }

    /**
     * Check if device has submitted feedback for this employee in the last week
     */
    private function hasSubmittedThisWeek($employeeCode, $deviceIdentifier)
    {
        $oneWeekAgo = Carbon::now()->subWeek();

        return Feedback::where('employee_code', $employeeCode)
            ->where('device_id', $deviceIdentifier)
            ->where('created_at', '>=', $oneWeekAgo)
            ->exists();
    }

    /*
   public function show($id)
{
    $feedback = Feedback::findOrFail($id);

    // mark related notification as read (optional)
    Notification::where('recipient_id', auth()->id())
        ->where('url', route('feedback.show', $id))
        ->update(['status' => 'read']);

    $employee = Employee::where('employee_code', $feedback->employee_code)->firstOrFail();
    $feedbacks = Feedback::where('employee_code', $employee->employee_code)
        ->latest()
        ->paginate(10); 
    $averageRating = round(Feedback::where('employee_code', $employee->employee_code)->avg('rate'), 2);

    return view('feedback.show', compact('employee', 'feedbacks', 'averageRating', 'feedback'));
}
*/
    public function show($id)
    {
        $feedback = Feedback::with('employee')->find($id);

        // mark related notification as read 
        Notification::where('recipient_id', auth()->id())
            ->where('url', route('feedback.show', $id))
            ->update(['status' => 'read']);

        if (!$feedback) {
            abort(404, 'Feedback not found.');
        }

        return view('feedback.show', compact('feedback'));
    }


    /**
     * Show report generation form
     */
    public function showReportForm()
    {
        $departments = Department::all();
        return view('feedback.report', compact('departments'));
    }

    /**
     * Generate Excel report
     */
    public function generateReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'period' => 'required|in:week,month,year,total',
            'start_date' => 'nullable|required_if:period,week,month,year|date',
            'departments' => 'nullable|array',
            'departments.*' => 'exists:departments,id',
        ], [
            'start_date.required_if' => 'The start date field is required when period is week, month, or year.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $period = $request->period;
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : null;
        $departments = $request->departments;

        $fileName = 'feedback_report_' . $period;

        if ($startDate) {
            $fileName .= '_from_' . $startDate->format('Y_m_d');
        }

        if ($departments && count($departments) > 0) {
            $deptNames = Department::whereIn('id', $departments)->pluck('name')->implode('_');
            $fileName .= '_' . str_replace(' ', '_', $deptNames);
        }

        $fileName .= '.xlsx';

        return Excel::download(new FeedbackReportExport($period, $startDate, $departments), $fileName);
    }
}

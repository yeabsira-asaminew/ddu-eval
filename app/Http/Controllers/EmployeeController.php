<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Feedback;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;


class EmployeeController extends Controller
{

    public function __construct()
{
    $this->middleware('auth');
}


    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $employees = Employee::select([
            'id',
            'employee_code',
            'first_name',
            'middle_name',
            'last_name',
            'gender',
            'date_of_birth',
            'phone_number',
            'email',
            'photo'
        ])->get();

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'first_name'    => 'required|string|max:100',
                'middle_name'   => 'required|string|max:100',
                'last_name'     => 'required|string|max:100',
                'gender'        => 'required|in:male,female',
                'date_of_birth' => 'required|date',
                'phone_number'  => 'required|string|max:20|unique:employees,phone_number',
                'email'         => 'nullable|email|unique:employees,email',
                'department_id' => 'required|exists:departments,id',
                'position' => 'required|string',
                'photo'         => 'image|max:5120',
            ]);


            if ($request->hasFile('photo')) {
                $randomNumber = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
                $extension = $request->file('photo')->getClientOriginalExtension();
                $timestamp = now()->format('Ymd_His');
                $filename = "Emp-{$randomNumber}-{$timestamp}.{$extension}";

                $validated['photo'] = $request->file('photo')->storeAs(
                    'employee_photos',
                    $filename,
                    'public'
                );
            }

            // Create employee first
            $employee = Employee::create($validated);

            // Generate QR Code automatically
            $this->generateAndSaveQr($employee);

            return redirect()->back()->with('success', 'Employee added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    // Function to generate QR and save path
private function generateAndSaveQr(Employee $employee)
{
    // Encrypt employee code
    $encryptedCode = Crypt::encryptString($employee->employee_code);

    // Generate unique file name
    $timestamp = now()->format('Ymd_His');
    $fileName  = "QR-Emp-{$employee->employee_code}-{$timestamp}.svg";
    $qrDir     = public_path('employee_qr_codes');

    // Ensure directory exists
    if (!file_exists($qrDir)) {
        if (!mkdir($qrDir, 0777, true) && !is_dir($qrDir)) {
            throw new \Exception("Failed to create directory for QR codes: {$qrDir}");
        }
    }

    $qrPath = $qrDir . '/' . $fileName;

    try {
        // Generate high-quality SVG QR code
        QrCode::format('svg')
            ->size(500)    // larger size for better quality
            ->margin(2)    // margin around QR code
            ->generate($encryptedCode, $qrPath);

        // Verify file creation
        if (!file_exists($qrPath)) {
            throw new \Exception("QR Code file could not be created at path: {$qrPath}");
        }

        // Save relative path in DB
        $employee->qr_code = "employee_qr_codes/{$fileName}";
        $employee->save();

    } catch (\Throwable $e) {
        // Display meaningful error in UI
        throw new \Exception("QR Code generation failed for employee {$employee->employee_code}: " . $e->getMessage());
    }
}

    // Admin manually generates QR if missing
    public function generateQrCode($id)
{
    try {
        $employee = Employee::findOrFail($id);

        $this->generateAndSaveQr($employee);

        return redirect()->back()->with('success', 'QR Code generated successfully!');
    } catch (\Throwable $e) {
        // Display the actual error message 
        return redirect()->back()->with('error', 'QR Code generation failed: ' . $e->getMessage());
    }
}


    /**
     * Display the specified resource.
     */
    public function edit(Employee $employee)
    {
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));
    }


    // Update employee
   public function update(Request $request, Employee $employee) 
{
    try {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:100',
            'middle_name'    => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'gender'         => 'required|in:male,female',
            'date_of_birth'  => 'required|date',
            'phone_number'   => 'required|string|max:20|unique:employees,phone_number,' . $employee->id,
            'email'          => 'nullable|email|unique:employees,email,' . $employee->id,
            'department_id'  => 'required|exists:departments,id',
            'position' => 'required|string',
            'photo'          => 'image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $randomNumber = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $timestamp = now()->format('Ymd_His');

            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = "Emp-{$randomNumber}-{$timestamp}.{$extension}";

            $validated['photo'] = $request->file('photo')->storeAs(
                'employee_photos',
                $filename,
                'public'
            );
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            $employee->delete();

            return redirect()->route('employees.index')
                ->with('success', 'Employee deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('employees.index')
                ->with('error', 'An error occurred while deleting the employee: ' . $e->getMessage());
        }
    }

    // Force delete (for soft deleted employees)
    public function forceDelete($id)
    {
        try {
            $employee = Employee::withTrashed()->findOrFail($id);

            // Delete photo if exists
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $employee->forceDelete();

            return redirect()->route('employees.index')
                ->with('success', 'Employee permanently deleted!');
        } catch (\Exception $e) {
            return redirect()->route('employees.index')
                ->with('error', 'An error occurred while permanently deleting the employee: ' . $e->getMessage());
        }
    }

    // Restore soft deleted employee
    public function restore($id)
    {
        try {
            $employee = Employee::withTrashed()->findOrFail($id);
            $employee->restore();

            return redirect()->route('employees.index')
                ->with('success', 'Employee restored successfully!');
        } catch (\Exception $e) {
            return redirect()->route('employees.index')
                ->with('error', 'An error occurred while restoring the employee: ' . $e->getMessage());
        }
    }

 public function show($id, Request $request)
{
    $employee = Employee::findOrFail($id);

    // Default: This month
    $now = Carbon::now();
    $thisMonth = $this->getAttendanceSummary($employee->employee_code, $now->month, $now->year);

    // All time
    $allTime = $this->getAttendanceSummary($employee->employee_code);

    // Check if current user is HR
    $isHR = $this->isHrUser();
    
    // Initialize feedback variables
    $feedbacks = collect();
    $averageRating = 0;
    $totalFeedbacks = 0;
    $filterType = 'month';
    $filterValue = date('m');
    $filterYear = date('Y');
    
    if ($isHR) {
        // Get filter parameters from request
        $filterType = $request->input('filter_type', 'month');
        $filterValue = $request->input('filter_' . $filterType, 
            $filterType === 'date' ? date('Y-m-d') : 
            ($filterType === 'month' ? date('m') : date('Y'))
        );
        $filterYear = $request->input('filter_year', date('Y'));

        // Get feedback data with filters - using employee_code instead of employee_id
        $feedbacksQuery = Feedback::where('employee_code', $employee->employee_code)
            ->orderBy('created_at', 'desc');
        
        // Apply filters
        switch ($filterType) {
            case 'date':
                $feedbacksQuery->whereDate('created_at', $filterValue);
                break;
            case 'month':
                $feedbacksQuery->whereMonth('created_at', $filterValue)
                              ->whereYear('created_at', $filterYear);
                break;
            case 'year':
                $feedbacksQuery->whereYear('created_at', $filterValue);
                break;
        }
        
        $feedbacks = $feedbacksQuery->paginate(10);

        // Calculate average rating for current filter - using rate field instead of rating
        $ratingQuery = Feedback::where('employee_code', $employee->employee_code);
        
        switch ($filterType) {
            case 'date':
                $ratingQuery->whereDate('created_at', $filterValue);
                break;
            case 'month':
                $ratingQuery->whereMonth('created_at', $filterValue)
                           ->whereYear('created_at', $filterYear);
                break;
            case 'year':
                $ratingQuery->whereYear('created_at', $filterValue);
                break;
        }
        
        $averageRating = $ratingQuery->avg('rate') ?? 0;
        $totalFeedbacks = $ratingQuery->count();
    }

    return view('employees.show', compact(
        'employee', 
        'thisMonth', 
        'allTime',
        'isHR',
        'feedbacks',
        'averageRating',
        'totalFeedbacks',
        'filterType',
        'filterValue',
        'filterYear'
    ));
}

public function generateFeedbackPdf($id, Request $request)
{
    try {
        // Check if user is HR
        if (!$this->isHrUser()) {
            abort(403, 'Unauthorized access.');
        }
        
        $employee = Employee::with('department')->findOrFail($id);
        
        $feedbacksQuery = Feedback::where('employee_code', $employee->employee_code)
            ->orderBy('created_at', 'desc');
        
        // Apply filters from request
        $filterType = $request->filter_type ?? 'month';
        $filterValue = $request->filter_value ?? ($filterType === 'date' ? date('Y-m-d') : ($filterType === 'month' ? date('m') : date('Y')));
        $filterYear = $request->filter_year ?? date('Y');
        
        switch ($filterType) {
            case 'date':
                $feedbacksQuery->whereDate('created_at', $filterValue);
                $periodText = date('F j, Y', strtotime($filterValue));
                break;
            case 'month':
                $feedbacksQuery->whereMonth('created_at', $filterValue)
                              ->whereYear('created_at', $filterYear);
                $periodText = date('F Y', mktime(0, 0, 0, $filterValue, 1, $filterYear));
                break;
            case 'year':
                $feedbacksQuery->whereYear('created_at', $filterValue);
                $periodText = $filterValue;
                break;
            default:
                $periodText = 'All Time';
        }
        
        $feedbacks = $feedbacksQuery->get();
        
        // Check if there are any feedbacks
        if ($feedbacks->isEmpty()) {
            return response()->json([
                'error' => 'No feedback data found for the selected period.'
            ], 404);
        }
        
        // Calculate average rating for the period
        $averageRating = $feedbacks->avg('rate') ?? 0;
        $totalFeedbacks = $feedbacks->count();
        
        // Use the correct PDF facade
        $pdf = PDF::loadView('employees.pdf.feedback-report', compact(
            'employee',
            'feedbacks',
            'averageRating',
            'totalFeedbacks',
            'periodText',
            'filterType'
        ));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download("feedback_report_{$employee->employee_code}.pdf");
        
    } catch (\Exception $e) {
        \Log::error('PDF Generation Error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Failed to generate PDF: ' . $e->getMessage()
        ], 500);
    }
}
 private function isHrUser()
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }
        
        // Get employee code from user
        $employeeCode = $user->employee_code;
        
        if (!$employeeCode) {
            return false;
        }
        
        // Find employee with this code
        $employee = Employee::where('employee_code', $employeeCode)->first();
        
        if (!$employee) {
            return false;
        }
        
        // Check if employee belongs to HR department
        $hrDepartment = Department::where('name', 'HR')->first();
        
        if (!$hrDepartment) {
            return false;
        }
        
        return $employee->department_id == $hrDepartment->id;
    }
// Update search method to include middle name
public function search(Request $request)
{
    $search = $request->get('search');

    $employees = Employee::query()
        ->when($search, function ($query, $search) {
            $query->where('employee_code', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) like ?", ["%{$search}%"])
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
        })
        ->limit(10)
        ->get();

    $results = $employees->map(function ($employee) {
        $fullName = trim($employee->first_name . ' ' . ($employee->middle_name ? $employee->middle_name . ' ' : '') . $employee->last_name);
        return [
            'id'   => $employee->employee_code,
            'text' => $employee->employee_code . ' - ' . $fullName,
        ];
    });

    return response()->json(['results' => $results]);
}

    public function fetchAttendanceSummary(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $month = $request->month;
        $year  = $request->year;
        $date  = $request->date; // optional for date filter

        $data = $this->getAttendanceSummary($employee->employee_code, $month, $year, $date);

        return response()->json($data);
    }

    private function getAttendanceSummary($employeeId, $month = null, $year = null, $date = null)
    {
        $query = Attendance::where('employee_code', $employeeId);

        if ($date) {
            $query->whereDate('date', $date);
        } elseif ($month && $year) {
            $query->whereMonth('date', $month)->whereYear('date', $year);
        }

        $morning = (clone $query)->where('session', 'morning');
        $afternoon = (clone $query)->where('session', 'afternoon');

        return [
            'morning' => [
                'present' => (clone $morning)->where('status', 'present')->count(),
                'absent'  => (clone $morning)->where('status', 'absent')->count(),
                'late'    => (clone $morning)->where('status', 'late')->count(),
            ],
            'afternoon' => [
                'present' => (clone $afternoon)->where('status', 'present')->count(),
                'absent'  => (clone $afternoon)->where('status', 'absent')->count(),
                'late'    => (clone $afternoon)->where('status', 'late')->count(),
            ],
        ];
    }

     

}

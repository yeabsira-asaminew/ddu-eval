<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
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

        return view('employees.show', compact('employee', 'thisMonth', 'allTime'));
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

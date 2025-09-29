<?php

// app/Http/Controllers/AttendanceController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceSetting;
use Illuminate\Support\Facades\Validator;


class AttendanceController extends Controller
{
    public function scan()
    {
        return view('attendance.scan');
    }

     public function store(Request $request)
    {
        // validate input
        $validator = Validator::make($request->all(), [
            'qr_code' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => 'QR code required'], 422);
        }

        // QR contains encrypted employee_code
        try {
            $employee_code = Crypt::decryptString($request->qr_code);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid QR code'], 422);
        }

        $employee = Employee::where('employee_code', $employee_code)->first();
        if (!$employee) return response()->json(['error' => 'Employee not found'], 404);

        if ($employee->status !== 'active') {
            return response()->json(['error' => 'Employee is not active'], 422);
        }
        if ($employee->on_leave) {
            return response()->json(['error' => 'Employee is on leave'], 422);
        }

        $now     = Carbon::now('Africa/Addis_Ababa');
        $today   = $now->toDateString();
        $time    = $now->format('H:i:s');

        $settings = AttendanceSetting::first();
        if (!$settings) return response()->json(['error' => 'Settings not configured'], 500);

        // Determine session: morning if hour < 12 else afternoon
        $session = $now->hour < 12 ? 'morning' : 'afternoon';

        // Block duplicates
        $existing = Attendance::where('employee_code', $employee_code)
            ->where('date', $today)
            ->where('session', $session)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Already recorded',
                'employee' => $employee,
                'status' => $existing->status
            ]);
        }

        // Exception?
        $dayKey = strtolower($now->englishDayOfWeek); // monday ... sunday
        $exceptionKey = "{$dayKey}_{$session}";
        $exceptions = $settings->exception_days ?? [];

        if (!empty($exceptions[$exceptionKey]) && $exceptions[$exceptionKey]) {
            $status = 'special';
        } else {
            // Regular timing logic
            $scheduleTimeStr = $session === 'morning'
                ? $settings->morning_entry
                : $settings->afternoon_entry;

            if (!$scheduleTimeStr) {
                // If schedule time missing, treat as present
                $status = 'present';
            } else {
                $scheduleTime = Carbon::createFromFormat('H:i:s', $scheduleTimeStr, 'Africa/Addis_Ababa')
                    ->setDate($now->year, $now->month, $now->day);

                $graceLimit = (clone $scheduleTime)->addMinutes((int)$settings->grace_time);

                if ($now->lte($scheduleTime)) {
                    $status = 'present';
                } elseif ($now->lte($graceLimit)) {
                    $status = 'late';
                } else {
                    // After grace: mark absent if they try to scan, but we still record with 'absent'
                    $status = 'absent';
                }
            }
        }

        $attendance = Attendance::create([
            'employee_code' => $employee_code,
            'date' => $today,
            'session' => $session,
            'entry_time' => $time,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'Attendance recorded',
            'employee' => [
                'employee_code' => $employee->employee_code,
                'first_name'    => $employee->first_name,
                'middle_name'   => $employee->middle_name,
                'photo'         => $employee->photo
                    ? asset($employee->photo)
                    : asset('images/default.png'),
            ],
            'status' => $status,
            'session' => $session,
            'time' => $time,
        ]);
    }
    /*
    public function store(Request $request)
    {
        // QR contains encrypted employee_code
        try {
            $employee_code = Crypt::decryptString($request->qr_code);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid QR code'], 422);
        }

        $employee = Employee::where('employee_code', $employee_code)->first();
        if (!$employee) return response()->json(['error' => 'Employee not found'], 404);

        if ($employee->status !== 'active') {
            return response()->json(['error' => 'Employee is not active'], 422);
        }
        if ($employee->on_leave) {
            return response()->json(['error' => 'Employee is on leave'], 422);
        }

        $now     = Carbon::now('Africa/Addis_Ababa');
        $today   = $now->toDateString();
        $time    = $now->format('H:i:s');

        $settings = AttendanceSetting::first();
        if (!$settings) return response()->json(['error' => 'Settings not configured'], 500);

        $session = $now->hour < 12 ? 'morning' : 'afternoon';

        // Block duplicates
        $existing = Attendance::where('employee_code', $employee_code)
            ->where('date', $today)
            ->where('session', $session)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Already recorded',
                'employee' => $employee,
                'status' => $existing->status
            ]);
        }

        // Exception?
        $dayKey = strtolower($now->englishDayOfWeek); // friday, saturday, sunday
        $exceptionKey = "{$dayKey}_{$session}";
        $exceptions = $settings->exception_days ?? [];
        if (!empty($exceptions[$exceptionKey])) {
            $status = 'special';
        } else {
            // Regular timing logic
            $scheduleTime = $session === 'morning'
                ? Carbon::parse($settings->morning_entry, 'Africa/Addis_Ababa')
                : Carbon::parse($settings->afternoon_entry, 'Africa/Addis_Ababa');

            $graceLimit = (clone $scheduleTime)->addMinutes((int)$settings->grace_time);

            if ($now->lte($scheduleTime)) {
                $status = 'present';
            } elseif ($now->lte($graceLimit)) {
                $status = 'late';
            } else {
                // Past grace; still allow record but mark late/absent as per policy — usually "absent".
                $status = 'absent';
            }
        }

        $attendance = Attendance::create([
            'employee_code' => $employee_code,
            'date' => $today,
            'session' => $session,
            'entry_time' => $time,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'Attendance recorded',
            'employee' => [
                'employee_code' => $employee->employee_code,
                'first_name'    => $employee->first_name,
                'middle_name'   => $employee->middle_name,
                'photo'         => $employee->photo
                    ? asset($employee->photo)
                    : asset('images/default.png'),
            ],
            'status' => $status,
            'session' => $session,
            'time' => $time,
        ]);
    }
*/
    public function report(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        $attendances = Attendance::with('employee')
            ->where('date', $date)
            ->orderBy('time_in')
            ->get();

        return view('attendance.report', compact('attendances', 'date'));
    }
}

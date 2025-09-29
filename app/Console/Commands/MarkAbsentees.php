<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MarkAbsentees extends Command
{
    protected $signature = 'mark:absentees';
    protected $description = 'Mark absent for employees who did not scan after schedule+grace for each session';

    public function handle()
    {
        $now = Carbon::now('Africa/Addis_Ababa');
        $today = $now->toDateString();

        $settings = AttendanceSetting::first();
        if (!$settings) {
            $this->error('Attendance settings not configured.');
            return 1;
        }

        $sessions = [
            'morning' => $settings->morning_entry,
            'afternoon' => $settings->afternoon_entry,
        ];

        $exceptions = $settings->exception_days ?? [];

        foreach ($sessions as $session => $timeStr) {
            if (!$timeStr) {
                // skip if not configured
                continue;
            }

            $sessionDateTime = Carbon::createFromFormat('H:i:s', $timeStr, 'Africa/Addis_Ababa')
                ->setDate($now->year, $now->month, $now->day);

            $graceLimit = (clone $sessionDateTime)->addMinutes((int)$settings->grace_time);

            // Only proceed if now is after the grace limit (we should create absentees)
            if ($now->lt($graceLimit)) {
                // Not yet time to mark absent
                continue;
            }

            // If this day/session is an exception, skip marking absent
            $dayKey = strtolower($now->englishDayOfWeek);
            $exceptionKey = "{$dayKey}_{$session}";
            if (!empty($exceptions[$exceptionKey]) && $exceptions[$exceptionKey]) {
                $this->info("Skipping absent marking for {$exceptionKey} (exception day).");
                continue;
            }

            // Find employees who are active and not on leave and don't have an attendance for today/session
            $employees = Employee::where('status', 'active')
                ->where('on_leave', false)
                ->whereNotExists(function ($query) use ($today, $session) {
                    $query->select(DB::raw(1))
                        ->from('attendances')
                        ->whereColumn('attendances.employee_code', 'employees.employee_code')
                        ->where('attendances.date', $today)
                        ->where('attendances.session', $session);
                })->get();

            $count = 0;
            foreach ($employees as $emp) {
                // Create absent record
                // Prevent race conditions — check again
                $exists = Attendance::where('employee_code', $emp->employee_code)
                    ->where('date', $today)
                    ->where('session', $session)
                    ->first();

                if ($exists) continue;

                Attendance::create([
                    'employee_code' => $emp->employee_code,
                    'date' => $today,
                    'session' => $session,
                    'entry_time' => null,
                    'status' => 'absent',
                ]);
                $count++;
            }

            $this->info("Marked {$count} absentees for {$session} session.");
        }

        return 0;
    }
}

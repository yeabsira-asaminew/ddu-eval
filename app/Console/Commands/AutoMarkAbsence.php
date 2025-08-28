<?php

// app/Console/Commands/AutoMarkAbsence.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Employee, Attendance, AttendanceSetting};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AutoMarkAbsence extends Command
{
    protected $signature = 'attendance:auto-mark-absence';
    protected $description = 'Mark employees as absent automatically after grace time ends';

    public function handle(): int
    {
        // Use your office timezone (EAT): Africa/Addis_Ababa
        $now = Carbon::now('Africa/Addis_Ababa');
        $today = $now->toDateString();

        $settings = AttendanceSetting::first();
        if (!$settings) {
            $this->warn('No attendance settings found.');
            return self::SUCCESS;
        }

        $grace = (int)($settings->grace_time ?? 15);
        $exceptions = $settings->exception_days ?? [];

        // Decide which session we are *closing* based on time
        $morningClose   = Carbon::parse($settings->morning_entry, 'Africa/Addis_Ababa')->addMinutes($grace);
        $afternoonClose = Carbon::parse($settings->afternoon_entry, 'Africa/Addis_Ababa')->addMinutes($grace);

        // We run the check independently for both sessions (idempotent).
        $this->closeSessionIfNeeded('morning',   $morningClose,   $today, $now, $exceptions);
        $this->closeSessionIfNeeded('afternoon', $afternoonClose, $today, $now, $exceptions);

        return self::SUCCESS;
    }

    protected function closeSessionIfNeeded(string $session, Carbon $closeAt, string $today, Carbon $now, array $exceptions): void
    {
        if ($now->lessThan($closeAt)) {
            // Not yet time to auto-mark this session.
            return;
        }

        $dayKey = strtolower($now->englishDayOfWeek); // e.g. "friday"
        $exceptionKey = "{$dayKey}_" . $session;      // e.g. "friday_morning"

        // If session is marked as exception/special — create "special" for all who have no record.
        $isException = !empty($exceptions[$exceptionKey]);

        // Pull all eligible employees in chunks
        Employee::query()
            ->where('status', 'active')
            ->where('on_leave', false)
            ->orderBy('id')
            ->chunk(500, function ($employees) use ($today, $session, $isException) {
                $rowsToInsert = [];

                foreach ($employees as $emp) {
                    $already = Attendance::where('employee_code', $emp->employee_code)
                        ->where('date', $today)
                        ->where('session', $session)
                        ->exists();

                    if ($already) continue;

                    $rowsToInsert[] = [
                        'employee_code' => $emp->employee_code,
                        'date'          => $today,
                        'session'       => $session,
                        'entry_time'    => null,
                        'status'        => $isException ? 'special' : 'absent',
                        'created_at'    => now('Africa/Addis_Ababa'),
                        'updated_at'    => now('Africa/Addis_Ababa'),
                    ];
                }

                if (!empty($rowsToInsert)) {
                    // Bulk insert for performance
                    Attendance::insert($rowsToInsert);
                }
            });
    }
}

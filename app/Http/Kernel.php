<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // Register your custom commands here if not using auto-discovery
        \App\Console\Commands\MarkAbsentees::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // schedule the mark:absentees command to run every 5 minutes
        $schedule->command('mark:absentees')->everyFiveMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        // Load commands in app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

    protected $middlewareGroups = [
    'web' => [
        \Illuminate\Session\Middleware\StartSession::class,    // important: session started
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\SetLocale::class,                 // <- put it AFTER StartSession
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ],
    // ...
];

}



<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\ChargeOneTimeBooking::class,
        Commands\ChargeRepeatTimeBooking::class,
        Commands\PayToCleaner::class,
        Commands\DuplicateBooking::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        Log::info('Cron running at--'.now());
        $schedule->command('charge:onetimebooking')->dailyAt('23:59')->timezone('UTC');
        $schedule->command('charge:repeatbooking')->sundays('23:00');
        $schedule->command('payto:cleaner')->monthlyOn(28,'23:59');
        $schedule->command('duplicate:booking')->dailyAt('3:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

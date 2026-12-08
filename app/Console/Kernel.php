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
        Commands\NotifyUsers::class,
        Commands\ExpireUsers::class,
        Commands\ExpireDocuments::class,
        Commands\CleanDownloads::class,
        Commands\NotifyEditDocuments::class,
        Commands\IndexFiles::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('user:expire')->weeklyOn(1,'6:00');
        //$schedule->command('user:notify')->weeklyOn(1,'6:00');
        $schedule->command('documents:expire')->weeklyOn(1,'6:00');
        $schedule->command('downloads:clean')->dailyAt('6:00');
        $schedule->command('documents:notify')->dailyAt('6:00');
        $schedule->command('documents:index')->everyMinute();
        $schedule->command('user:notify')->dailyAt('6:00');
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}

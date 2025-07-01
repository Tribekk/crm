<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('horizon:snapshot')->everyFiveMinutes();
        $schedule->command('telescope:prune --hours=72')->dailyAt('03:00');
        // Генерация таблицы с месячной нормой
        $schedule->command('user-production-rate')
            ->yearlyOn(1, 1, '01:00');
        // Автоматическая установка задач на паузу
        $schedule->command('task-auto-pause --short')
            ->daily()
            ->at('17:00');
        $schedule->command('task-auto-pause')
            ->daily()
            ->at('18:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

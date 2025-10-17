<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Artisan commands register section
     */
    protected $commands = [
        \App\Console\Commands\ProcessInvoicesCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // উদাহরণস্বরূপ, প্রতিদিন রাত ১২টায় রিপোর্ট চালাতে পারেন
        $schedule->command('orders:process-invoices')->everyMinute();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}

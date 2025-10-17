<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\OrderRepositoryInterface;
use App\Jobs\GenerateInvoiceJob;

class ProcessInvoicesCommand extends Command
{
    protected $signature = 'orders:process-invoices';
    protected $description = 'Find paid but uninvoiced orders and dispatch invoice jobs';

    public function __construct(protected OrderRepositoryInterface $orderRepo)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $orders = $this->orderRepo->findPaidUninvoiced();
        foreach ($orders as $order) {
            GenerateInvoiceJob::dispatch($order->id);
        }

        $this->info("Dispatched jobs for {$orders->count()} orders.");
        return 0;
    }
}

<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Order;

class GenerateInvoiceJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public int $orderId)
    {
    }

    public function handle(): void
    {
        $order = Order::with('items')->find($this->orderId);
        if (!$order) return;
        $content = "Invoice for Order: {$order->order_number}\n";
        $content .= "Total: {$order->total_amount}\n\nItems:\n";
        foreach ($order->items as $i) {
            $content .= "Product {$i->product_id} x {$i->quantity} @ {$i->price}\n";
        }
        $path = storage_path("app/invoices/invoice_{$order->order_number}.txt");
        if (!file_exists(dirname($path))) mkdir(dirname($path), 0755, true);
        file_put_contents($path, $content);
        $order->update(['status' => 'invoiced', 'invoiced_at' => now()]);
    }
}

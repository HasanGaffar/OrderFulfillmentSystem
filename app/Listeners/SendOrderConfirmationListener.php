<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * ইমেইল পাঠানোর সিমুলেশন (লেটার্টি বা লেটারেকর্ড)
 */
class SendOrderConfirmationListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderPlaced $event): void
    {
        // এখানে Mail::to(...)->send(...) ব্যবহার করতে পারেন
        \Log::info('Simulate email for order ' . $event->order->id);
    }
}

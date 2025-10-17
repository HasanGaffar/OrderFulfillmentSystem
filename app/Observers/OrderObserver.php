<?php
// Developer: Hasan | Reviewed: 2025-10-17
namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Str;

class OrderObserver
{
    public function creating(Order $order): void
    {
        // ইউনিক অর্ডার নম্বর (simple approach)
        $order->order_number = 'ORD-' . strtoupper(Str::random(8));
    }
}

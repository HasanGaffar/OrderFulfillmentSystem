<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->role === 'buyer') {
            return $order->buyer_id === $user->id;
        }
        if ($user->role === 'seller') {
            // seller can view if any order_item has this seller
            return $order->items()->where('seller_id', $user->id)->exists();
        }
        return false;
    }
}

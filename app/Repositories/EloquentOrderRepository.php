<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Repositories;

use App\Models\Order;

class EloquentOrderRepository implements OrderRepositoryInterface
{

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findPaidUninvoiced(): \Illuminate\Support\Collection
    {
        return Order::where('status', 'paid')->whereNull('invoiced_at')->get();
    }


    public function findWithItems($id): \Illuminate\Database\Eloquent\Model|Order|\Illuminate\Database\Eloquent\Collection|null
    {
        return Order::with('items.product')->findOrFail($id);
    }
}

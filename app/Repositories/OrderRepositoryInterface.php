<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Repositories;

use App\Models\Order;

interface OrderRepositoryInterface
{

    public function create(array $data): Order;

    public function findPaidUninvoiced(): \Illuminate\Support\Collection;

    public function findWithItems($id);

}

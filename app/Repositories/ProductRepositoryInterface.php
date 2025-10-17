<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Repositories;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;

    public function decreaseStock(Product $product, int $amount): void;
}

<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    public function decreaseStock(Product $product, int $amount): void
    {
        $product->decrement('stock_quantity', $amount);
    }
}

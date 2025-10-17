<?php

// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\{Model, SoftDeletes, Relations\BelongsTo};


/**
 * @method static create(array $array)
 */
class OrderItem extends Model
{
    use SoftDeletes;

    protected $table = 'order_items';

    protected array $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'update_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'order_id',
        'product_id',
        'seller_id',
        'quantity',
        'price'
    ];

    final public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    final public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    final public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}

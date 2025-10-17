<?php

// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\{Model, SoftDeletes, Relations\BelongsTo};


/**
 * @method static find(int $id)
 * @method static create(array $array)
 * @property float $price
 * @property int $stock_quantity
 */
class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'user_id',
        'name',
        'price',
        'stock_quantity'
    ];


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

    final public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}

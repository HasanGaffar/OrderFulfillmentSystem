<?php

// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Models;

use Carbon\CarbonInterface;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\{Model, Relations\HasMany, SoftDeletes, Relations\BelongsTo};


/**
 * @method static create(array $data)
 * @method static where(string $string, string $string1)
 * @property int|string $order_number
 * @property mixed $items
 * @property mixed $id
 * @property int $buyer_id
 * @property float $total_amount
 * @property mixed|string $status
 * @property CarbonInterface|Carbon|mixed $invoiced_at
 */
class Order extends Model
{
    use SoftDeletes;

    protected $table = 'orders';

    protected array $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'invoiced_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'update_at' => 'datetime',
        'deleted_at' => 'datetime',
        'invoiced_at' => 'datetime',
    ];

    const ORDER_STATUS = ['pending', 'paid', 'invoiced'];

    protected $fillable = [
        'order_number',
        'buyer_id',
        'total_amount',
        'status',
        'invoiced_at'
    ];

    final public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    final public function buyer():BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}

<?php

declare(strict_types=1);

namespace App\Orders\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'public_uuid',
        'status',
        'total_amount',
        'currency',
        'placed_at',
        'cancelled_at',
        'cancel_reason',
    ];

    protected $casts = [
        'user_id' => 'int',
        'total_amount' => 'int',
        'placed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }
}

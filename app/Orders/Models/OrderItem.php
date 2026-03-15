<?php

declare(strict_types=1);

namespace App\Orders\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'price',
        'quantity',
    ];

    protected $casts = [
        'order_id' => 'int',
        'product_id' => 'int',
        'price' => 'int',
        'quantity' => 'int',
    ];

    public static function newFactory(): OrderItemFactory
    {
        return OrderItemFactory::new();
    }
}

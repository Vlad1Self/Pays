<?php

declare(strict_types=1);

namespace App\Products\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'amount',
    ];

    protected $casts = [
        'amount' => 'int',
    ];

    public static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
}

<?php

declare(strict_types=1);

namespace App\Stock\Models;

use Database\Factories\StockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'version',
    ];

    protected $casts = [
        'product_id' => 'int',
        'quantity' => 'int',
        'version' => 'int',
    ];

    public static function newFactory(): StockFactory
    {
        return StockFactory::new();
    }
}

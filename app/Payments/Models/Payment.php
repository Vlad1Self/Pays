<?php

declare(strict_types=1);

namespace App\Payments\Models;

use Illuminate\Database\Eloquent\Model;

final class Payment extends Model
{
    protected $fillable = [
        'public_uuid',
        'order_public_uuid',
        'amount',
        'currency',
        'status',
        'provider',
        'provider_reference',
        'meta',
    ];

    protected $casts = [
        'amount' => 'int',
        'meta' => 'array',
    ];
}

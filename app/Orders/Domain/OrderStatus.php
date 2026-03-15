<?php

declare(strict_types=1);

namespace App\Orders\Domain;

enum OrderStatus: string
{
    case Draft = 'draft';
    case Placed = 'placed';
    case Cancelled = 'cancelled';
    case Paid = 'paid';
}

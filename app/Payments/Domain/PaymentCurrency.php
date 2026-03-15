<?php

declare(strict_types=1);

namespace App\Payments\Domain;

final class PaymentCurrency
{
    public const ALLOWED = ['EUR', 'USD', 'RUB'];

    public static function isAllowed(string $currency): bool
    {
        return in_array($currency, self::ALLOWED, true);
    }
}

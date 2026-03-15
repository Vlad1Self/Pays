<?php

declare(strict_types=1);

namespace App\Payments\Domain;

final class PaymentProvider
{
    public const ALLOWED = ['fake', 'stripe'];

    public static function isAllowed(string $provider): bool
    {
        return in_array($provider, self::ALLOWED, true);
    }
}

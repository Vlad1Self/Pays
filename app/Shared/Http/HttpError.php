<?php

declare(strict_types=1);

namespace App\Shared\Http;

use RuntimeException;

abstract class HttpError extends RuntimeException
{
    public function __construct(
        private readonly string $errorCode,
        private readonly int $status,
        private readonly array $meta = [],
        ?string $message = null,
    ) {
        parent::__construct($message ?? $errorCode);
    }

    public function code(): string
    {
        return $this->errorCode;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function meta(): array
    {
        return $this->meta;
    }
}

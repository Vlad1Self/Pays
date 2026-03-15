<?php

namespace App\Products\Application\Results;

final readonly class ProductData
{
    public function __construct(
        public int $id,
        public string $sku,
        public string $name,
        public int $amount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['id'],
            (string) $data['sku'],
            (string) $data['name'],
            (int) $data['amount'],
        );
    }
}

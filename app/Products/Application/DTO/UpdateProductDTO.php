<?php

namespace App\Products\Application\DTO;

final readonly class UpdateProductDTO
{
    public function __construct(
        public string $sku,
        public string $name,
        public int $amount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['sku'],
            (string) $data['name'],
            (int) $data['amount'],
        );
    }
}

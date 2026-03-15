<?php

declare(strict_types=1);

namespace App\Orders\Application\DTO;

final readonly class AddOrderItemDTO
{
    public function __construct(
        public string $publicUuid,
        public int $productId,
        public int $price,
        public int $quantity,
    ) {}

    public static function fromArray(string $publicUuid, array $data): self
    {
        return new self(
            publicUuid: $publicUuid,
            productId: (int) $data['product_id'],
            price: (int) $data['price'],
            quantity: (int) $data['quantity'],
        );
    }
}

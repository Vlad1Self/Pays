<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Orders\Domain\OrderStatus;
use App\Orders\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

final class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => OrderStatus::Draft->value,
            'total_amount' => 0,
            'currency' => 'EUR',
            'placed_at' => null,
            'cancelled_at' => null,
            'cancel_reason' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn() => [
            'status' => OrderStatus::Draft->value,
            'placed_at' => null,
        ]);
    }

    public function placed(): static
    {
        return $this->state(fn() => [
            'status' => OrderStatus::Placed->value,
            'placed_at' => now(),
        ]);
    }

    public function cancelled(?string $reason = null): static
    {
        return $this->state(fn() => [
            'status' => OrderStatus::Cancelled->value,
            'cancelled_at' => now(),
            'cancel_reason' => $reason,
        ]);
    }
}

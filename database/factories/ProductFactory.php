<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Products\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'sku' => $this->faker->unique()->bothify('SKU-????-####'),
            'name' => $this->faker->words(2, true),
            'amount' => $this->faker->numberBetween(0, 100000),
        ];
    }

    public function withSku(string $sku): static
    {
        return $this->state(fn() => [
            'sku' => $sku,
        ]);
    }
}

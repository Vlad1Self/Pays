<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Products\Models\Product;
use App\Stock\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

final class StockFactory extends Factory
{
    protected $model = Stock::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'quantity' => $this->faker->numberBetween(0, 100),
            'version' => 1,
        ];
    }
}

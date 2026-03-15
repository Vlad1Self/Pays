<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Products\Models\Product;
use App\Stock\Models\Stock;
use Illuminate\Database\Seeder;

final class StockSeeder extends Seeder
{
    public function run(): void
    {
        $defaultQty = 50;
        $products = Product::query()->orderBy('id')->get();

        foreach ($products as $index => $product) {
            $quantity = $defaultQty;

            if ($index === 0) {
                $quantity = 0;
            } elseif ($index === 1) {
                $quantity = 2;
            }

            Stock::query()->create([
                'product_id' => (int) $product->id,
                'quantity' => $quantity,
                'version' => 1,
            ]);
        }
    }
}

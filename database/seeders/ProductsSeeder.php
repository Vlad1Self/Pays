<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Products\Models\Product;
use Illuminate\Database\Seeder;

final class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $sku = sprintf('SKU-%04d', $i);

            Product::factory()
                ->withSku($sku)
                ->create([
                    'name' => "Product {$i}",
                    'amount' => 1000 + ($i * 10),
                ]);
        }
    }
}

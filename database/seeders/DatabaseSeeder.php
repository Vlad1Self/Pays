<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            IdentitySeeder::class,
            ProductsSeeder::class,
            StockSeeder::class,
            OrdersSeeder::class,
        ]);
    }
}

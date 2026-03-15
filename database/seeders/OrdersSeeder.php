<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Identity\Models\User;
use App\Orders\Domain\OrderStatus;
use App\Orders\Models\Order;
use App\Orders\Models\OrderItem;
use App\Products\Models\Product;
use App\Stock\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class OrdersSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->pluck('id');
        $products = Product::query()->orderBy('id')->get();
        $stocks = Stock::query()->get()->keyBy('product_id');

        $this->seedDraftOrders(3, $users, $products);
        $this->seedPlacedOrders(3, $users, $products, $stocks);
    }

    private function seedDraftOrders(int $count, Collection $users, Collection $products): void
    {
        for ($i = 0; $i < $count; $i++) {
            $order = Order::query()->create([
                'user_id' => $users->random() ?? null,
                'public_uuid' => (string) Str::uuid(),
                'status' => OrderStatus::Draft->value,
                'total_amount' => 0,
                'currency' => 'EUR',
                'placed_at' => null,
                'cancelled_at' => null,
                'cancel_reason' => null,
            ]);

            $items = $products->shuffle()->take(2);
            $total = 0;

            foreach ($items as $product) {
                $quantity = 1;
                $price = (int) $product->amount;

                OrderItem::query()->create([
                    'order_id' => (int) $order->id,
                    'product_id' => (int) $product->id,
                    'price' => $price,
                    'quantity' => $quantity,
                ]);

                $total += $price * $quantity;
            }

            $order->total_amount = $total;
            $order->save();
        }
    }

    private function seedPlacedOrders(
        int $count,
        Collection $users,
        Collection $products,
        Collection $stocks
    ): void {
        $availableProducts = $products->filter(function (Product $product) use ($stocks): bool {
            $stock = $stocks->get($product->id);
            return $stock !== null && (int) $stock->quantity > 0;
        });

        if ($availableProducts->isEmpty()) {
            return;
        }

        for ($i = 0; $i < $count; $i++) {
            $order = Order::query()->create([
                'user_id' => $users->random() ?? null,
                'public_uuid' => (string) Str::uuid(),
                'status' => OrderStatus::Placed->value,
                'total_amount' => 0,
                'currency' => 'EUR',
                'placed_at' => now(),
                'cancelled_at' => null,
                'cancel_reason' => null,
            ]);

            $items = $availableProducts->shuffle()->take(2);
            $total = 0;

            foreach ($items as $product) {
                $stock = $stocks->get($product->id);
                if ($stock === null || (int) $stock->quantity <= 0) {
                    continue;
                }

                $quantity = min(2, (int) $stock->quantity);
                $price = (int) $product->amount;

                OrderItem::query()->create([
                    'order_id' => (int) $order->id,
                    'product_id' => (int) $product->id,
                    'price' => $price,
                    'quantity' => $quantity,
                ]);

                $stock->quantity = (int) $stock->quantity - $quantity;
                $stock->version = (int) $stock->version + 1;
                $stock->save();

                $total += $price * $quantity;
            }

            $order->total_amount = $total;
            $order->save();
        }
    }

}

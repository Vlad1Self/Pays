<?php

declare(strict_types=1);

namespace Tests\Feature\Orders;

use App\Identity\Models\User;
use App\Orders\Models\Order;
use App\Orders\Models\OrderItem;
use App\Products\Models\Product;
use App\Stock\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class PlaceOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_place_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/orders/test-uuid/place');

        $response->assertStatus(401);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
        $response->assertJson([
            'error' => [
                'code' => 'unauthenticated',
            ],
        ]);
    }

    public function test_place_returns_not_found_for_unknown_uuid(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/orders/unknown-uuid/place');

        $response->assertStatus(404);
        $response->assertJson([
            'error' => [
                'code' => 'order_not_found',
                'meta' => [
                    'public_uuid' => 'unknown-uuid',
                ],
            ],
        ]);
    }

    public function test_place_returns_conflict_when_no_items(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'draft',
            'total_amount' => 0,
            'placed_at' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/orders/{$order->public_uuid}/place");

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'order_has_no_items',
            ],
        ]);
    }

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

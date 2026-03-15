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

final class CancelOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancel_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/orders/test-uuid/cancel');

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

    public function test_cancel_returns_not_found_for_unknown_uuid(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/orders/unknown-uuid/cancel');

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

    public function test_cancel_draft_order(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'draft',
            'total_amount' => 0,
            'placed_at' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/orders/{$order->public_uuid}/cancel");

        $response->assertOk();
        $response->assertJson([
            'id' => $order->id,
            'public_uuid' => $order->public_uuid,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_cancel_is_idempotent_for_cancelled_order(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'cancelled',
            'total_amount' => 0,
            'placed_at' => null,
            'cancelled_at' => now(),
            'cancel_reason' => 'duplicate',
        ]);

        $response = $this->withToken($token)->postJson("v1/api/orders/{$order->public_uuid}/cancel");

        $response->assertOk();
        $response->assertJson([
            'id' => $order->id,
            'public_uuid' => $order->public_uuid,
            'status' => 'cancelled',
            'cancel_reason' => 'duplicate',
        ]);
    }

    public function test_cancel_returns_conflict_for_not_cancellable_status(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'paid',
            'total_amount' => 0,
            'placed_at' => now(),
        ]);

        $response = $this->withToken($token)->postJson("v1/api/orders/{$order->public_uuid}/cancel");

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'order_not_cancellable',
            ],
        ]);
    }

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

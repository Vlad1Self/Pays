<?php

declare(strict_types=1);

namespace Tests\Feature\Orders;

use App\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_can_be_created_in_draft_status(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/orders');

        $response->assertOk();
        $response->assertJsonStructure([
            'id',
            'user_id',
            'public_uuid',
            'status',
            'total_amount',
            'currency',
            'placed_at',
            'cancelled_at',
            'cancel_reason',
            'items',
        ]);
        $response->assertJson([
            'status' => 'draft',
            'total_amount' => 0,
            'currency' => 'EUR',
            'placed_at' => null,
            'cancelled_at' => null,
            'cancel_reason' => null,
            'items' => [],
        ]);

        $publicUuid = (string) $response->json('public_uuid');
        $this->assertTrue(Str::isUuid($publicUuid));

        $this->assertDatabaseHas('orders', [
            'id' => (int) $response->json('id'),
            'user_id' => (int) $response->json('user_id'),
            'public_uuid' => $publicUuid,
            'status' => 'draft',
            'total_amount' => 0,
            'currency' => 'EUR',
            'placed_at' => null,
            'cancelled_at' => null,
            'cancel_reason' => null,
        ]);
    }

    public function test_create_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/orders');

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

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

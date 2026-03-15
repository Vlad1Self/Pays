<?php

declare(strict_types=1);

namespace Tests\Feature\Payments;

use App\Identity\Models\User;
use App\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class CreatePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_can_be_created(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'placed',
            'total_amount' => 1999,
            'currency' => 'EUR',
            'placed_at' => now(),
        ]);

        $response = $this->withToken($token)->postJson('v1/api/payments', [
            'order_public_uuid' => (string) $order->public_uuid,
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'uuid',
            'amount',
            'currency',
            'status',
            'provider',
            'provider_reference',
            'order_public_uuid',
        ]);
        $response->assertJson([
            'amount' => 1999,
            'currency' => 'EUR',
            'status' => 'pending',
            'provider' => null,
            'provider_reference' => null,
            'order_public_uuid' => (string) $order->public_uuid,
        ]);

        $publicUuid = (string) $response->json('uuid');
        $this->assertTrue(Str::isUuid($publicUuid));

        $this->assertDatabaseHas('payments', [
            'public_uuid' => $publicUuid,
            'amount' => 1999,
            'currency' => 'EUR',
            'status' => 'pending',
            'provider' => null,
            'order_public_uuid' => (string) $order->public_uuid,
        ]);
    }

    public function test_create_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/payments', [
            'order_public_uuid' => 'order-uuid',
        ]);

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

    public function test_create_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/payments', [
            'amount' => 0,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'error' => [
                'code' => 'validation_failed',
            ],
        ]);
        $response->assertJsonStructure([
            'error' => [
                'code',
                'message',
                'meta' => [
                    'fields' => [
                        'order_public_uuid',
                    ],
                ],
            ],
        ]);
    }

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

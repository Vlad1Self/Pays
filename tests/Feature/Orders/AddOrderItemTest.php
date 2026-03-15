<?php

declare(strict_types=1);

namespace Tests\Feature\Orders;

use App\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AddOrderItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_item_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/orders/test-uuid/items', [
            'price' => 0,
            'quantity' => 0,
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
                        'product_id',
                        'price',
                        'quantity',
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

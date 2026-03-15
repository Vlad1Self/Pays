<?php

declare(strict_types=1);

namespace Tests\Feature\Stock;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AdjustStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_adjust_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();
        $product = Product::factory()->create();

        $this->withToken($token)->postJson("v1/api/stocks/{$product->id}")->assertOk();

        $response = $this->withToken($token)->patchJson("v1/api/stocks/{$product->id}", []);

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
                        'delta',
                    ],
                ],
            ],
        ]);
    }

    public function test_adjust_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $response = $this->patchJson("v1/api/stocks/{$product->id}", [
            'delta' => 1,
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

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

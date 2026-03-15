<?php

declare(strict_types=1);

namespace Tests\Feature\Stock;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class InitStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_can_be_initialized(): void
    {
        $token = $this->authToken();
        $product = Product::factory()->create();

        $response = $this->withToken($token)->postJson("v1/api/stocks/{$product->id}");

        $response->assertOk();
        $response->assertJsonStructure([
            'id',
            'product_id',
            'quantity',
            'version',
        ]);
        $response->assertJson([
            'product_id' => $product->id,
            'quantity' => 0,
            'version' => 1,
        ]);

        $this->assertDatabaseHas('stocks', [
            'product_id' => $product->id,
            'quantity' => 0,
            'version' => 1,
        ]);
    }

    public function test_init_is_idempotent(): void
    {
        $token = $this->authToken();
        $product = Product::factory()->create();

        $this->withToken($token)->postJson("v1/api/stocks/{$product->id}")->assertOk();

        $second = $this->withToken($token)->postJson("v1/api/stocks/{$product->id}");

        $second->assertOk();
        $second->assertJson([
            'product_id' => $product->id,
            'quantity' => 0,
            'version' => 1,
        ]);
        $this->assertDatabaseCount('stocks', 1);
    }

    public function test_init_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $response = $this->postJson("v1/api/stocks/{$product->id}");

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

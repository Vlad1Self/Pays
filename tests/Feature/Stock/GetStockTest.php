<?php

declare(strict_types=1);

namespace Tests\Feature\Stock;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class GetStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_can_be_fetched(): void
    {
        $token = $this->authToken();
        $product = Product::factory()->create();

        $this->withToken($token)->postJson("v1/api/stocks/{$product->id}")->assertOk();

        $response = $this->withToken($token)->getJson("v1/api/stocks/{$product->id}");

        $response->assertOk();
        $response->assertJson([
            'product_id' => $product->id,
            'quantity' => 0,
            'version' => 1,
        ]);
    }

    public function test_get_returns_not_found_for_missing_stock(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->getJson('v1/api/stocks/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'error' => [
                'code' => 'stock_not_found',
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_get_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("v1/api/stocks/{$product->id}");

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

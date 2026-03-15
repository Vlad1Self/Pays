<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ListProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_list_returns_items_and_pagination_meta(): void
    {
        $token = $this->authToken();

        Product::factory()->count(3)->create();

        $response = $this->withToken($token)->getJson('v1/api/products?limit=2&offset=1');

        $response->assertOk();
        $response->assertJsonStructure([
            'items' => [
                '*' => ['id', 'sku', 'name', 'amount'],
            ],
            'limit',
            'offset',
            'total',
        ]);
        $response->assertJson([
            'limit' => 2,
            'offset' => 1,
            'total' => 3,
        ]);
        $response->assertJsonCount(2, 'items');
    }

    public function test_list_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->getJson('v1/api/products?limit=0&offset=-1');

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
                        'limit',
                        'offset',
                    ],
                ],
            ],
        ]);
    }

    public function test_list_requires_authentication(): void
    {
        $response = $this->getJson('v1/api/products?limit=2&offset=0');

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

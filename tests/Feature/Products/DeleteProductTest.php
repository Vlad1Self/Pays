<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DeleteProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_deleted(): void
    {
        $token = $this->authToken();

        $product = Product::factory()->create();

        $response = $this->withToken($token)->deleteJson("v1/api/products/{$product->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_delete_returns_not_found_for_missing_product(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->deleteJson('v1/api/products/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'error' => [
                'code' => 'product_not_found',
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_delete_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("v1/api/products/{$product->id}");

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

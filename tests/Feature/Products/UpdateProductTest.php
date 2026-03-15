<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class UpdateProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_updated(): void
    {
        $token = $this->authToken();

        $product = Product::factory()
            ->withSku('SKU-OLD')
            ->create([
                'name' => 'Old Name',
                'amount' => 100,
            ]);

        $response = $this->withToken($token)->putJson("v1/api/products/{$product->id}", [
            'sku' => 'SKU-NEW',
            'name' => 'New Name',
            'amount' => 250,
        ]);

        $response->assertOk();
        $response->assertJson([
            'id' => $product->id,
            'sku' => 'SKU-NEW',
            'name' => 'New Name',
            'amount' => 250,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'sku' => 'SKU-NEW',
            'name' => 'New Name',
            'amount' => 250,
        ]);
    }

    public function test_update_returns_not_found_for_missing_product(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->putJson('v1/api/products/99999', [
            'sku' => 'SKU-NEW',
            'name' => 'New Name',
            'amount' => 250,
        ]);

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

    public function test_update_returns_error_when_sku_taken_by_another_product(): void
    {
        $token = $this->authToken();

        $product = Product::factory()
            ->withSku('SKU-ONE')
            ->create();

        Product::factory()
            ->withSku('SKU-TWO')
            ->create();

        $response = $this->withToken($token)->putJson("v1/api/products/{$product->id}", [
            'sku' => 'SKU-TWO',
            'name' => 'Name',
            'amount' => 10,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'error' => [
                'code' => 'sku_already_taken',
                'meta' => [
                    'sku' => 'SKU-TWO',
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_update_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $product = Product::factory()->create();

        $response = $this->withToken($token)->putJson("v1/api/products/{$product->id}", [
            'sku' => '',
            'name' => '',
            'amount' => -1,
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
                        'sku',
                        'name',
                        'amount',
                    ],
                ],
            ],
        ]);
    }

    public function test_update_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $response = $this->putJson("v1/api/products/{$product->id}", [
            'sku' => 'SKU-NEW',
            'name' => 'New Name',
            'amount' => 250,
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

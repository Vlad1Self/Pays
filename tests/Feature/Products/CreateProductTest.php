<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Identity\Models\User;
use App\Products\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CreateProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created(): void
    {
        $token = $this->authToken();

        $payload = [
            'sku' => 'SKU-0001',
            'name' => 'Red Chair',
            'amount' => 1500,
        ];

        $response = $this->withToken($token)->postJson('v1/api/products', $payload);

        $response->assertOk();
        $response->assertJsonStructure([
            'id',
            'sku',
            'name',
            'amount',
        ]);
        $response->assertJson([
            'sku' => 'SKU-0001',
            'name' => 'Red Chair',
            'amount' => 1500,
        ]);

        $productId = (int) $response->json('id');

        $this->assertDatabaseHas('products', [
            'sku' => 'SKU-0001',
            'name' => 'Red Chair',
            'amount' => 1500,
        ]);

        $this->assertDatabaseHas('stocks', [
            'product_id' => $productId,
            'quantity' => 0,
            'version' => 1,
        ]);
    }

    public function test_product_cannot_be_created_with_taken_sku(): void
    {
        $token = $this->authToken();

        Product::factory()
            ->withSku('SKU-TAKEN')
            ->create();

        $response = $this->withToken($token)->postJson('v1/api/products', [
            'sku' => 'SKU-TAKEN',
            'name' => 'Another',
            'amount' => 100,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'error' => [
                'code' => 'sku_already_taken',
                'message' => 'Product with this sku already exists.',
                'meta' => [
                    'sku' => 'SKU-TAKEN',
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_create_validation_failed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/products', [
            'sku' => '',
            'name' => '',
            'amount' => -5,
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

    public function test_create_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/products', [
            'sku' => 'SKU-0001',
            'name' => 'Red Chair',
            'amount' => 1500,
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

<?php

declare(strict_types=1);

namespace Tests\Feature\Payments;

use App\Identity\Models\User;
use App\Payments\Domain\PaymentStatus;
use App\Payments\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SelectPaymentProviderTest extends TestCase
{
    use RefreshDatabase;

    public function test_select_provider_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/payments/test-uuid/provider', [
            'provider' => 'stripe',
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

    public function test_select_provider_returns_not_found(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/payments/unknown-uuid/provider', [
            'provider' => 'stripe',
        ]);

        $response->assertStatus(404);
        $response->assertJson([
            'error' => [
                'code' => 'payment_not_found',
                'meta' => [
                    'public_uuid' => 'unknown-uuid',
                ],
            ],
        ]);
    }

    public function test_select_provider_not_allowed_returns_contract_error(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/payments/test-uuid/provider', [
            'provider' => 'unknown',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'error' => [
                'code' => 'payment_provider_not_allowed',
                'meta' => [
                    'provider' => 'unknown',
                ],
            ],
        ]);
    }

    public function test_provider_can_be_selected(): void
    {
        $token = $this->authToken();

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => 'order-uuid-1',
            'amount' => 1500,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => null,
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/provider", [
            'provider' => 'stripe',
        ]);

        $response->assertOk();
        $response->assertJson([
            'uuid' => $payment->public_uuid,
            'provider' => 'stripe',
        ]);

        $this->assertDatabaseHas('payments', [
            'public_uuid' => $payment->public_uuid,
            'provider' => 'stripe',
        ]);
    }

    public function test_provider_change_for_non_pending_is_not_allowed(): void
    {
        $token = $this->authToken();

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => 'order-uuid-2',
            'amount' => 1500,
            'currency' => 'EUR',
            'status' => PaymentStatus::Succeeded->value,
            'provider' => null,
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/provider", [
            'provider' => 'stripe',
        ]);

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'payment_provider_not_selectable',
            ],
        ]);
    }

    public function test_provider_change_when_reference_exists_is_not_allowed(): void
    {
        $token = $this->authToken();

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => 'order-uuid-3',
            'amount' => 1500,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => null,
            'provider_reference' => 'ref-1',
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/provider", [
            'provider' => 'stripe',
        ]);

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'payment_provider_not_selectable',
            ],
        ]);
    }

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

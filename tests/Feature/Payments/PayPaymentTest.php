<?php

declare(strict_types=1);

namespace Tests\Feature\Payments;

use App\Identity\Models\User;
use App\Payments\Domain\PaymentStatus;
use App\Payments\Models\Payment;
use App\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class PayPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_pay_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/payments/test-uuid/pay');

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

    public function test_pay_returns_not_found(): void
    {
        $token = $this->authToken();

        $response = $this->withToken($token)->postJson('v1/api/payments/unknown-uuid/pay');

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

    public function test_pay_requires_provider(): void
    {
        $token = $this->authToken();

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => 'order-uuid-1',
            'amount' => 1200,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => null,
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/pay");

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'payment_provider_not_selected',
            ],
        ]);
    }

    public function test_pay_fails_for_non_pending(): void
    {
        $token = $this->authToken();

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => 'order-uuid-2',
            'amount' => 1200,
            'currency' => 'EUR',
            'status' => PaymentStatus::Failed->value,
            'provider' => 'fake',
            'provider_reference' => 'ref-1',
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/pay");

        $response->assertStatus(409);
        $response->assertJson([
            'error' => [
                'code' => 'payment_not_payable',
            ],
        ]);
    }

    public function test_payment_can_be_paid(): void
    {
        $token = $this->authToken();

        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'placed',
            'total_amount' => 1200,
            'currency' => 'EUR',
            'placed_at' => now(),
        ]);

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => (string) $order->public_uuid,
            'amount' => 1200,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => 'stripe',
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->withToken($token)->postJson("v1/api/payments/{$payment->public_uuid}/pay");

        $response->assertOk();
        $response->assertJson([
            'uuid' => $payment->public_uuid,
            'status' => 'paid',
            'provider' => 'stripe',
        ]);

        $this->assertDatabaseHas('payments', [
            'public_uuid' => $payment->public_uuid,
            'status' => 'paid',
            'provider' => 'stripe',
        ]);

        $this->assertDatabaseHas('orders', [
            'public_uuid' => $order->public_uuid,
            'status' => 'paid',
        ]);
    }

    private function authToken(): string
    {
        $user = User::factory()->create();

        return $user->createToken('test')->plainTextToken;
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Payments;

use App\Orders\Models\Order;
use App\Payments\Domain\PaymentStatus;
use App\Payments\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

final class ProviderCallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_callback_marks_payment_paid_and_order_paid(): void
    {
        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'placed',
            'total_amount' => 2000,
            'currency' => 'EUR',
            'placed_at' => now(),
        ]);

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => (string) $order->public_uuid,
            'amount' => 2000,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => 'stripe',
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->postJson("v1/api/payments/{$payment->public_uuid}/provider-callback", [
            'status' => 'succeeded',
            'provider' => 'stripe',
            'provider_reference' => 'stripe-123',
        ]);

        $response->assertOk();
        $response->assertJson([
            'uuid' => $payment->public_uuid,
            'status' => 'paid',
            'provider' => 'stripe',
            'provider_reference' => 'stripe-123',
        ]);

        $this->assertDatabaseHas('payments', [
            'public_uuid' => $payment->public_uuid,
            'status' => 'paid',
            'provider_reference' => 'stripe-123',
        ]);
        $this->assertDatabaseHas('orders', [
            'public_uuid' => $order->public_uuid,
            'status' => 'paid',
        ]);
    }

    public function test_callback_failed_marks_payment_failed(): void
    {
        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'placed',
            'total_amount' => 2000,
            'currency' => 'EUR',
            'placed_at' => now(),
        ]);

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => (string) $order->public_uuid,
            'amount' => 2000,
            'currency' => 'EUR',
            'status' => PaymentStatus::Pending->value,
            'provider' => 'fake',
            'provider_reference' => null,
            'meta' => null,
        ]);

        $response = $this->postJson("v1/api/payments/{$payment->public_uuid}/provider-callback", [
            'status' => 'failed',
            'provider' => 'fake',
        ]);

        $response->assertOk();
        $response->assertJson([
            'uuid' => $payment->public_uuid,
            'status' => 'failed',
            'provider' => 'fake',
        ]);

        $this->assertDatabaseHas('payments', [
            'public_uuid' => $payment->public_uuid,
            'status' => 'failed',
        ]);
    }

    public function test_callback_idempotent_for_paid(): void
    {
        $order = Order::query()->create([
            'user_id' => null,
            'public_uuid' => (string) Str::uuid(),
            'status' => 'paid',
            'total_amount' => 2000,
            'currency' => 'EUR',
            'placed_at' => now(),
        ]);

        $payment = Payment::query()->create([
            'public_uuid' => (string) Str::uuid(),
            'order_public_uuid' => (string) $order->public_uuid,
            'amount' => 2000,
            'currency' => 'EUR',
            'status' => PaymentStatus::Paid->value,
            'provider' => 'stripe',
            'provider_reference' => 'stripe-123',
            'meta' => null,
        ]);

        $response = $this->postJson("v1/api/payments/{$payment->public_uuid}/provider-callback", [
            'status' => 'succeeded',
            'provider' => 'stripe',
            'provider_reference' => 'stripe-123',
        ]);

        $response->assertOk();
        $response->assertJson([
            'uuid' => $payment->public_uuid,
            'status' => 'paid',
            'provider' => 'stripe',
        ]);
    }
}

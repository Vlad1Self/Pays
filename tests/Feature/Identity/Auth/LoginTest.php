<?php

declare(strict_types=1);

namespace Tests\Feature\Identity\Auth;

use App\Identity\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_token(): void
    {
        User::factory()
            ->credentials('john@mail.com', 'secret12345')
            ->create();

        $response = $this->postJson('v1/api/auth/login', [
            'email' => 'john@mail.com',
            'password' => 'secret12345',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'token',
            'user' => ['id', 'name', 'email'],
        ]);

        $this->assertSame('john@mail.com', $response->json('user.email'));
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()
            ->credentials('john@mail.com', UserFactory::DEFAULT_PASSWORD)
            ->create();

        $response = $this->postJson('v1/api/auth/login', [
            'email' => 'john@mail.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
        $response->assertJson([
            'error' => [
                'code' => 'invalid_credentials',
            ],
        ]);
    }

    public function test_user_cannot_login_with_unknown_email(): void
    {
        $response = $this->postJson('v1/api/auth/login', [
            'email' => 'missing@mail.com',
            'password' => 'any-password',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'error' => [
                'code' => 'invalid_credentials',
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_login_validation_failed_returns_contract_error(): void
    {
        $response = $this->postJson('v1/api/auth/login', [
            'email' => 'not-an-email',
            'password' => '',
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
                        'email',
                        'password',
                    ],
                ],
            ],
        ]);
    }
}

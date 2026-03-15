<?php

declare(strict_types=1);

namespace Tests\Feature\Identity\Auth;

use App\Identity\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_token(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john@mail.com',
            'password' => 'secret12345',
        ];

        $response = $this->postJson('v1/api/auth/register', $payload);

        $response->assertOk();

        $response->assertJsonStructure([
            'token',
            'user' => ['id', 'name', 'email'],
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@mail.com',
            'name' => 'John Doe',
        ]);

        $user = User::query()->where('email', 'john@mail.com')->firstOrFail();

        $this->assertNotSame('secret12345', $user->password);
        $this->assertTrue(Hash::check('secret12345', $user->password));
    }

    public function test_user_cannot_register_with_taken_email(): void
    {
        User::factory()
            ->credentials('taken@mail.com', UserFactory::DEFAULT_PASSWORD)
            ->create();

        $response = $this->postJson('v1/api/auth/register', [
            'name' => 'Another',
            'email' => 'taken@mail.com',
            'password' => 'secret12345',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'error' => [
                'code' => 'email_already_taken',
                'message' => 'User with this email already exists.',
                'meta' => [
                    'email' => 'taken@mail.com',
                ],
            ],
        ]);
        $response->assertJsonStructure([
            'error' => ['code', 'message', 'meta'],
        ]);
    }

    public function test_register_validation_failed_returns_contract_error(): void
    {
        $response = $this->postJson('v1/api/auth/register', [
            'name' => 'John',
            'email' => 'not-an-email',
            'password' => '123',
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

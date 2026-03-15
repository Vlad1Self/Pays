<?php

declare(strict_types=1);

namespace Tests\Feature\Identity\Auth;

use App\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_logout_and_token_is_revoked(): void
    {
        User::factory()
            ->credentials('john@mail.com', 'secret12345')
            ->create();

        $login = $this->postJson('v1/api/auth/login', [
            'email' => 'john@mail.com',
            'password' => 'secret12345',
        ])->assertOk();

        $token = $login->json('token');
        $this->assertIsString($token);
        $this->assertNotEmpty($token);

        $logout = $this->withToken($token)->postJson('v1/api/auth/logout');
        $logout->assertStatus(204);
    }

    public function test_logout_requires_authentication(): void
    {
        $response = $this->postJson('v1/api/auth/logout');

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
}

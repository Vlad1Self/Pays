<?php

declare(strict_types=1);

namespace Tests\Feature\Identity\Auth;

use App\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class MeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_me(): void
    {
        User::factory()
            ->credentials('john@mail.com', 'secret12345')
            ->create([
                'name' => 'John Doe',
            ]);

        $login = $this->postJson('v1/api/auth/login', [
            'email' => 'john@mail.com',
            'password' => 'secret12345',
        ])->assertOk();

        $token = $login->json('token');
        $this->assertIsString($token);
        $this->assertNotEmpty($token);

        $me = $this->withToken($token)->getJson('v1/api/auth/me');

        $me->assertOk();
        $me->assertJsonStructure([
            'id',
            'name',
            'email',
        ]);

        $me->assertJson([
            'email' => 'john@mail.com',
            'name' => 'John Doe',
        ]);
    }

    public function test_me_requires_authentication(): void
    {
        $response = $this->getJson('v1/api/auth/me');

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

    public function test_me_with_invalid_token_returns_unauthenticated(): void
    {
        $response = $this->withToken('invalid-token')->getJson('v1/api/auth/me');

        $response->assertStatus(401);
        $response->assertJson([
            'error' => [
                'code' => 'unauthenticated',
            ],
        ]);
    }
}

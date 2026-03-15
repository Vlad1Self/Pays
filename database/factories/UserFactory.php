<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Identity\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class UserFactory extends Factory
{
    protected $model = User::class;

    public const DEFAULT_PASSWORD = 'password';

    protected static ?string $passwordHash = null;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => self::$passwordHash ??= Hash::make(self::DEFAULT_PASSWORD),
            'remember_token' => Str::random(10),
        ];
    }

    public function withEmail(string $email): static
    {
        return $this->state(fn() => [
            'email' => $email,
        ]);
    }

    public function withPassword(string $plainPassword): static
    {
        return $this->state(fn() => [
            'password' => Hash::make($plainPassword),
        ]);
    }

    public function credentials(string $email, string $plainPassword): static
    {
        return $this
            ->withEmail($email)
            ->withPassword($plainPassword);
    }
}

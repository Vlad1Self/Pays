<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Identity\Models\User;
use Illuminate\Database\Seeder;

final class IdentitySeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => 'password',
        ]);

        User::factory()->count(10)->create();
    }
}

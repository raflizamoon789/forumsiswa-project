<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name'     => fake()->name(),
            'nis'      => fake()->unique()->numerify('24########'),
            'username' => substr(preg_replace('/[^a-zA-Z0-9_]/', '_', fake()->unique()->userName()), 0, 15) . fake()->unique()->numerify('####'),
            'email'    => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role'     => 'siswa',
            'points'   => 0,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin']);
    }

    public function moderator(): static
    {
        return $this->state(fn () => ['role' => 'moderator']);
    }
}

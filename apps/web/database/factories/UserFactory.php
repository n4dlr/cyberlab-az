<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password_hash' => static::$password ??= Hash::make('Password123!'),
            'role' => User::ROLE_STUDENT,
            'totp_secret' => null,
            'locale' => 'az',
            'theme' => 'dark',
            'ethics_accepted_at' => now(),
            'last_seen_at' => now(),
            'disabled_at' => null,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function instructor(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_INSTRUCTOR,
        ]);
    }

    public function withoutEthics(): static
    {
        return $this->state(fn () => [
            'ethics_accepted_at' => null,
        ]);
    }
}

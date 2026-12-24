<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Komanda-'.fake()->unique()->numberBetween(100, 9999),
            'invite_code_hash' => hash('sha256', Str::random(16)),
            'owner_id' => User::factory(),
        ];
    }
}

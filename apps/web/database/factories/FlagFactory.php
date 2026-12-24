<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Flag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Flag>
 */
class FlagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'challenge_id' => Challenge::factory(),
            'user_id' => User::factory(),
            'flag_hmac' => hash_hmac('sha256', Str::random(24), 'test-secret'),
            'issued_at' => now(),
        ];
    }
}

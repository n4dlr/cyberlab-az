<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'challenge_id' => Challenge::factory(),
            'user_id' => User::factory(),
            'is_correct' => true,
            'submitted_hash' => hash('sha256', Str::random(20)),
            'ip' => fake()->ipv4(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Challenge>
 */
class ChallengeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'slug' => 'ctf-'.fake()->unique()->numberBetween(100, 9999),
            'category' => 'fundamentals',
            'difficulty' => 1,
            'points' => 100,
            'flag_mode' => 'dynamic_hmac',
        ];
    }
}

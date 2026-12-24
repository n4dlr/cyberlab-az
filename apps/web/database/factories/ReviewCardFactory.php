<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\ReviewCard;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReviewCard>
 */
class ReviewCardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'question_id' => Question::factory(),
            'due_at' => now(),
            'interval_days' => 1,
            'ease' => 2.50,
        ];
    }
}

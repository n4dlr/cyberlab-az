<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Hint;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hint>
 */
class HintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'challenge_id' => Challenge::factory(),
            'position' => 1,
            'cost' => 10,
            'body' => fake()->sentence(),
        ];
    }
}

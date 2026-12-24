<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\User;
use App\Models\Writeup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Writeup>
 */
class WriteupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'challenge_id' => Challenge::factory(),
            'author_id' => User::factory(),
            'body' => "# Həll yolu\n\nAddım-addım izah.",
            'status' => 'published',
        ];
    }
}

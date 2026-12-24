<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\XpEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<XpEvent>
 */
class XpEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'source_type' => 'lesson',
            'source_id' => 1,
            'points' => 50,
        ];
    }
}

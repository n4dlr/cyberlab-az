<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'CTF Yarışı '.fake()->numberBetween(1, 999),
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHours(12),
            'scoring_mode' => 'dynamic',
            'freeze_at' => now()->addHours(11),
        ];
    }
}

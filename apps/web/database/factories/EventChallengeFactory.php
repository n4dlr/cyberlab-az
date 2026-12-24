<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Event;
use App\Models\EventChallenge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventChallenge>
 */
class EventChallengeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'challenge_id' => Challenge::factory(),
            'points' => 250,
        ];
    }
}

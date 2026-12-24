<?php

namespace Database\Factories;

use App\Models\Badge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Badge>
 */
class BadgeFactory extends Factory
{
    public function definition(): array
    {
        $n = fake()->unique()->numberBetween(1, 9999);

        return [
            'slug' => 'badge-'.$n,
            'title' => 'Nişan '.$n,
            'rule' => ['type' => 'lessons_completed', 'count' => 1],
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Lab;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lab>
 */
class LabFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'slug' => 'lab-'.fake()->unique()->numberBetween(100, 9999),
            'runtime' => 'docker',
            'image' => 'cyberlab/m00-base:latest',
            'cpu_limit' => 0.50,
            'mem_limit' => 256,
            'ttl_minutes' => 60,
            'network_profile' => 'isolated_internal',
        ];
    }
}

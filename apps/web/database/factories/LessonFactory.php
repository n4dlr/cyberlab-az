<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    public function definition(): array
    {
        $num = fake()->unique()->numberBetween(100, 9999);

        return [
            'module_id' => Module::factory(),
            'code' => 'M00-L'.$num,
            'slug' => 'lesson-'.$num,
            'title' => 'Dərs '.$num,
            'difficulty' => 1,
            'est_minutes' => 30,
            'version' => 1,
            'status' => 'published',
        ];
    }
}

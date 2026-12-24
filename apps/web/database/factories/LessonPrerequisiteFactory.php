<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\LessonPrerequisite;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LessonPrerequisite>
 */
class LessonPrerequisiteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'required_lesson_id' => Lesson::factory(),
        ];
    }
}

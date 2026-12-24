<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\LessonSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LessonSection>
 */
class LessonSectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'kind' => 'concept',
            'position' => 1,
            'body_md' => "## İzah\n\nNümunə mətn.",
        ];
    }
}

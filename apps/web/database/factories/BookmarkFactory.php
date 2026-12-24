<?php

namespace Database\Factories;

use App\Models\Bookmark;
use App\Models\Lesson;
use App\Models\LessonSection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bookmark>
 */
class BookmarkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'lesson_id' => Lesson::factory(),
            'section_id' => LessonSection::factory(),
        ];
    }
}

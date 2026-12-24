<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Lab;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Services\ContentImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2ContentImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_35_lessons_from_m00_to_m05_import_cleanly(): void
    {
        $stats = app(ContentImportService::class)->importFromDirectory();

        $this->assertSame(91, Lesson::count());
        $this->assertSame(16, Module::count()); // M00..M05 + M10..M14 + M20..M23 + M30
        $this->assertSame(91, Quiz::count());
        $this->assertSame(91, Lab::count());
        $this->assertSame(91, Challenge::count());
        $this->assertGreaterThanOrEqual(20, $stats['glossary_terms']);

        foreach (Quiz::withCount('questions')->get() as $quiz) {
            $this->assertGreaterThanOrEqual(8, $quiz->questions_count, "Quiz {$quiz->id} sual sayı 8-dən azdır");
        }
    }
}

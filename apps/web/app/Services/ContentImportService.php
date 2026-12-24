<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Challenge;
use App\Models\GlossaryTerm;
use App\Models\Hint;
use App\Models\Lab;
use App\Models\Lesson;
use App\Models\LessonPrerequisite;
use App\Models\LessonSection;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Track;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Yaml\Yaml;

class ContentImportService
{
    public function importFromDirectory(?string $basePath = null): array
    {
        $path = $basePath ?? config('cyberlab.content_path', base_path('../../content'));

        if (! File::isDirectory($path)) {
            throw new \RuntimeException("Məzmun qovluğu tapılmadı: {$path}");
        }

        $stats = [
            'tracks' => 0,
            'modules' => 0,
            'lessons' => 0,
            'sections' => 0,
            'quizzes' => 0,
            'glossary_terms' => 0,
            'labs' => 0,
            'challenges' => 0,
        ];

        return DB::transaction(function () use ($path, &$stats) {
            $glossaryFile = $path.DIRECTORY_SEPARATOR.'glossary.yaml';
            if (File::exists($glossaryFile)) {
                $terms = Yaml::parseFile($glossaryFile)['terms'] ?? [];
                foreach ($terms as $entry) {
                    GlossaryTerm::updateOrCreate(
                        ['term' => $entry['term']],
                        [
                            'translation' => $entry['translation'] ?? '',
                            'definition' => $entry['definition'] ?? '',
                        ]
                    );
                    $stats['glossary_terms']++;
                }
            }

            $lessonDirs = collect(File::directories($path))
                ->filter(fn (string $dir) => File::exists($dir.DIRECTORY_SEPARATOR.'lesson.md'))
                ->sort();

            $pendingPrerequisites = [];

            foreach ($lessonDirs as $dir) {
                $parsed = $this->parseLessonMarkdown(File::get($dir.DIRECTORY_SEPARATOR.'lesson.md'));
                $meta = $parsed['meta'];

                $track = Track::updateOrCreate(
                    ['slug' => $meta['track_slug'] ?? 'core-foundations'],
                    [
                        'title' => $meta['track_title'] ?? 'Baza Təlim Yolu (Core Foundations)',
                        'description' => $meta['track_description'] ?? '0-dan peşəkar səviyyəyə addım-addım təhlükəsizlik təməli.',
                        'position' => (int) ($meta['track_position'] ?? 1),
                    ]
                );
                $stats['tracks']++;

                $module = Module::updateOrCreate(
                    ['code' => $meta['module_code']],
                    [
                        'track_id' => $track->id,
                        'slug' => $meta['module_slug'],
                        'title' => $meta['module_title'],
                        'phase' => (int) ($meta['phase'] ?? 1),
                        'position' => (int) ($meta['module_position'] ?? 1),
                    ]
                );
                $stats['modules']++;

                $lesson = Lesson::updateOrCreate(
                    ['code' => $meta['code']],
                    [
                        'module_id' => $module->id,
                        'slug' => $meta['slug'],
                        'title' => $meta['title'],
                        'difficulty' => (int) ($meta['difficulty'] ?? 1),
                        'est_minutes' => (int) ($meta['est_minutes'] ?? 30),
                        'version' => (int) ($meta['version'] ?? 1),
                        'status' => $meta['status'] ?? 'published',
                    ]
                );
                $stats['lessons']++;

                LessonSection::where('lesson_id', $lesson->id)->delete();
                foreach ($parsed['sections'] as $index => $section) {
                    LessonSection::create([
                        'lesson_id' => $lesson->id,
                        'kind' => $section['kind'],
                        'position' => $index + 1,
                        'body_md' => $section['body_md'],
                    ]);
                    $stats['sections']++;
                }

                $cheatsheetFile = $dir.DIRECTORY_SEPARATOR.'cheatsheet.md';
                if (File::exists($cheatsheetFile)) {
                    LessonSection::create([
                        'lesson_id' => $lesson->id,
                        'kind' => 'cheatsheet',
                        'position' => count($parsed['sections']) + 1,
                        'body_md' => trim(File::get($cheatsheetFile)),
                    ]);
                    $stats['sections']++;
                }

                if (! empty($meta['prerequisites']) && is_array($meta['prerequisites'])) {
                    $pendingPrerequisites[$lesson->id] = $meta['prerequisites'];
                }

                $quizFile = $dir.DIRECTORY_SEPARATOR.'quiz.yaml';
                if (File::exists($quizFile)) {
                    $quizData = Yaml::parseFile($quizFile);
                    $quiz = Quiz::updateOrCreate(
                        ['lesson_id' => $lesson->id],
                        [
                            'pass_score' => (int) ($quizData['pass_score'] ?? 70),
                            'attempt_limit' => $quizData['attempt_limit'] ?? 5,
                        ]
                    );
                    $quiz->questions()->delete();

                    foreach ($quizData['questions'] ?? [] as $qIndex => $qItem) {
                        $question = Question::create([
                            'quiz_id' => $quiz->id,
                            'type' => $qItem['type'] ?? 'single',
                            'body' => $qItem['body'],
                            'explanation' => $qItem['explanation'] ?? '',
                            'position' => $qIndex + 1,
                        ]);

                        foreach ($qItem['answers'] ?? [] as $ans) {
                            Answer::create([
                                'question_id' => $question->id,
                                'body' => $ans['body'],
                                'is_correct' => (bool) ($ans['is_correct'] ?? false),
                            ]);
                        }
                    }
                    $stats['quizzes']++;
                }

                $labFile = $dir.DIRECTORY_SEPARATOR.'lab.yaml';
                if (File::exists($labFile)) {
                    $labData = Yaml::parseFile($labFile);
                    Lab::updateOrCreate(
                        ['slug' => $labData['slug']],
                        [
                            'lesson_id' => $lesson->id,
                            'runtime' => $labData['runtime'] ?? 'docker',
                            'image' => $labData['image'] ?? 'cyberlab/m00-base:latest',
                            'cpu_limit' => (float) ($labData['cpu_limit'] ?? 0.5),
                            'mem_limit' => (int) ($labData['mem_limit'] ?? 256),
                            'ttl_minutes' => (int) ($labData['ttl_minutes'] ?? 60),
                            'network_profile' => $labData['network_profile'] ?? 'isolated_internal',
                        ]
                    );
                    $stats['labs']++;

                    if (! empty($labData['challenge'])) {
                        $cData = $labData['challenge'];
                        $challenge = Challenge::updateOrCreate(
                            ['slug' => $cData['slug']],
                            [
                                'lesson_id' => $lesson->id,
                                'category' => $cData['category'] ?? 'fundamentals',
                                'difficulty' => (int) ($cData['difficulty'] ?? 1),
                                'points' => (int) ($cData['points'] ?? 100),
                                'flag_mode' => $cData['flag_mode'] ?? 'dynamic_hmac',
                            ]
                        );
                        $challenge->hints()->delete();
                        foreach ($labData['hints'] ?? [] as $hIndex => $hintItem) {
                            Hint::create([
                                'challenge_id' => $challenge->id,
                                'position' => $hIndex + 1,
                                'cost' => (int) ($hintItem['cost'] ?? 10),
                                'body' => $hintItem['body'],
                            ]);
                        }
                        $stats['challenges']++;
                    }
                }
            }

            foreach ($pendingPrerequisites as $lessonId => $codes) {
                LessonPrerequisite::where('lesson_id', $lessonId)->delete();
                foreach ($codes as $reqCode) {
                    $required = Lesson::where('code', $reqCode)->first();
                    if ($required && $required->id !== $lessonId) {
                        LessonPrerequisite::create([
                            'lesson_id' => $lessonId,
                            'required_lesson_id' => $required->id,
                        ]);
                    }
                }
            }

            return $stats;
        });
    }

    public function parseLessonMarkdown(string $raw): array
    {
        if (! preg_match('/\A---\s*\R(.*?)\R---\s*\R(.*)\z/s', $raw, $matches)) {
            throw new \RuntimeException('Dərs faylında YAML frontmatter tapılmadı.');
        }

        $meta = Yaml::parse($matches[1]);
        $body = trim($matches[2]);

        $parts = preg_split('/^<!--\s*section:([a-z0-9_-]+)\s*-->\s*$/m', $body, -1, PREG_SPLIT_DELIM_CAPTURE);
        $sections = [];

        if (count($parts) <= 1) {
            $sections[] = ['kind' => 'concept', 'body_md' => $body];
        } else {
            for ($i = 1; $i < count($parts); $i += 2) {
                $kind = trim($parts[$i]);
                $content = trim($parts[$i + 1] ?? '');
                if ($content !== '') {
                    $sections[] = ['kind' => $kind, 'body_md' => $content];
                }
            }
        }

        return ['meta' => $meta, 'sections' => $sections];
    }
}

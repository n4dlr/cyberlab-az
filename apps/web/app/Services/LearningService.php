<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\Progress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\ReviewCard;
use App\Models\Track;
use App\Models\User;
use App\Models\XpEvent;
use Illuminate\Support\Collection;

class LearningService
{
    public function isLessonUnlocked(User $user, Lesson $lesson): bool
    {
        if ($user->isAdmin() || $user->isInstructor()) {
            return true;
        }

        $requiredIds = $lesson->prerequisites()->pluck('lessons.id');
        if ($requiredIds->isEmpty()) {
            return true;
        }

        $completedCount = Progress::query()
            ->where('user_id', $user->id)
            ->whereIn('lesson_id', $requiredIds)
            ->where('state', 'completed')
            ->count();

        return $completedCount === $requiredIds->count();
    }

    public function getRoadmapForUser(User $user): array
    {
        $tracks = Track::query()
            ->with(['modules.lessons.prerequisites', 'modules.lessons.quiz'])
            ->orderBy('position')
            ->get();

        $progressMap = Progress::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('lesson_id');

        $passedQuizIds = QuizAttempt::query()
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->where('quiz_attempts.user_id', $user->id)
            ->whereColumn('quiz_attempts.score', '>=', 'quizzes.pass_score')
            ->pluck('quizzes.id')
            ->flip();

        $completedLessonIds = $progressMap
            ->filter(fn (Progress $p) => $p->state === 'completed')
            ->keys()
            ->flip();

        return $tracks->map(function (Track $track) use ($user, $progressMap, $passedQuizIds, $completedLessonIds) {
            return [
                'id' => $track->id,
                'slug' => $track->slug,
                'title' => $track->title,
                'description' => $track->description,
                'modules' => $track->modules->map(function ($module) use ($user, $progressMap, $passedQuizIds, $completedLessonIds) {
                    return [
                        'id' => $module->id,
                        'code' => $module->code,
                        'slug' => $module->slug,
                        'title' => $module->title,
                        'phase' => $module->phase,
                        'lessons' => $module->lessons->map(function (Lesson $lesson) use ($user, $progressMap, $passedQuizIds, $completedLessonIds) {
                            $prereqIds = $lesson->prerequisites->pluck('id');
                            $unlocked = $user->isAdmin() || $user->isInstructor()
                                || $prereqIds->every(fn (int $id) => $completedLessonIds->has($id));
                            $prog = $progressMap->get($lesson->id);

                            return [
                                'id' => $lesson->id,
                                'code' => $lesson->code,
                                'slug' => $lesson->slug,
                                'title' => $lesson->title,
                                'difficulty' => $lesson->difficulty,
                                'est_minutes' => $lesson->est_minutes,
                                'unlocked' => $unlocked,
                                'state' => $prog?->state ?? 'not_started',
                                'last_section_id' => $prog?->last_section_id,
                                'quiz_id' => $lesson->quiz?->id,
                                'quiz_passed' => $lesson->quiz ? $passedQuizIds->has($lesson->quiz->id) : false,
                                'prerequisites' => $lesson->prerequisites->pluck('code')->values()->all(),
                            ];
                        })->values(),
                    ];
                })->values(),
            ];
        })->values()->all();
    }

    public function submitQuizAttempt(User $user, Quiz $quiz, array $selectedAnswers): array
    {
        $quiz->load(['questions.answers']);
        $questions = $quiz->questions;
        $total = $questions->count();
        $correctCount = 0;
        $results = [];

        foreach ($questions as $question) {
            $chosen = collect($selectedAnswers[$question->id] ?? [])
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $correctIds = $question->answers
                ->where('is_correct', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $isCorrect = $chosen->isNotEmpty() && $chosen->all() === $correctIds->all();
            if ($isCorrect) {
                $correctCount++;
            }

            $this->scheduleReviewCard($user->id, $question->id, $isCorrect);

            $results[] = [
                'question_id' => $question->id,
                'is_correct' => $isCorrect,
                'correct_answer_ids' => $correctIds->all(),
                'explanation' => $question->explanation,
            ];
        }

        $score = $total > 0 ? (int) round(($correctCount / $total) * 100) : 0;
        $passed = $score >= $quiz->pass_score;

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'score' => $score,
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        if ($passed) {
            $alreadyAwarded = XpEvent::query()
                ->where('user_id', $user->id)
                ->where('source_type', 'quiz')
                ->where('source_id', $quiz->id)
                ->exists();

            if (! $alreadyAwarded) {
                XpEvent::create([
                    'user_id' => $user->id,
                    'source_type' => 'quiz',
                    'source_id' => $quiz->id,
                    'points' => 50,
                ]);
            }
        }

        return [
            'attempt' => $attempt,
            'score' => $score,
            'pass_score' => $quiz->pass_score,
            'passed' => $passed,
            'correct_count' => $correctCount,
            'total_questions' => $total,
            'results' => $results,
        ];
    }

    public function scheduleReviewCard(int $userId, int $questionId, bool $isCorrect): ReviewCard
    {
        $card = ReviewCard::firstOrNew([
            'user_id' => $userId,
            'question_id' => $questionId,
        ]);

        if (! $card->exists) {
            $card->interval_days = $isCorrect ? 1 : 0;
            $card->ease = 2.50;
            $card->due_at = $isCorrect ? now()->addDay() : now()->addMinutes(10);
        } else {
            if ($isCorrect) {
                $nextInterval = $card->interval_days <= 0 ? 1 : (int) max(1, round($card->interval_days * $card->ease));
                $card->interval_days = min($nextInterval, 180);
                $card->ease = min(3.00, round($card->ease + 0.10, 2));
                $card->due_at = now()->addDays($card->interval_days);
            } else {
                $card->interval_days = 1;
                $card->ease = max(1.30, round($card->ease - 0.20, 2));
                $card->due_at = now()->addHours(4);
            }
        }

        $card->save();

        return $card;
    }

    public function evaluatePlacement(User $user, array $answersByCode): array
    {
        $score = 0;
        $total = count($answersByCode);
        foreach ($answersByCode as $isRight) {
            if ($isRight) {
                $score++;
            }
        }

        $percent = $total > 0 ? (int) round(($score / $total) * 100) : 0;

        $recommendedCode = match (true) {
            $percent >= 80 => 'M00-L03',
            $percent >= 50 => 'M00-L02',
            default => 'M00-L01',
        };

        if ($percent >= 80) {
            $m01 = Lesson::whereIn('code', ['M00-L01', 'M00-L02'])->get();
            foreach ($m01 as $lesson) {
                Progress::updateOrCreate(
                    ['user_id' => $user->id, 'lesson_id' => $lesson->id],
                    ['state' => 'completed', 'completed_at' => now()]
                );
            }
        }

        return [
            'score_percent' => $percent,
            'recommended_lesson' => $recommendedCode,
        ];
    }
}

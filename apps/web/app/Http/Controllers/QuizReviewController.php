<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\ReviewCard;
use App\Services\LearningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizReviewController extends Controller
{
    public function __construct(private readonly LearningService $learning) {}

    public function showQuiz(Request $request, int $id): View
    {
        $quiz = Quiz::with(['lesson', 'questions.answers'])->findOrFail($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $quiz->lesson)) {
            abort(403, 'Bu test dərs kilidli olduğu üçün əlçatan deyil.');
        }

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Shuffle answers per question server-side so the correct option is never always first
        foreach ($quiz->questions as $question) {
            $question->setRelation('answers', $question->answers->shuffle()->values());
        }

        return view('pages.quiz', [
            'quiz' => $quiz,
            'attempts' => $attempts,
            'result' => session('quiz_result'),
        ]);
    }

    public function submitAttempt(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $quiz = Quiz::with('lesson')->findOrFail($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $quiz->lesson)) {
            return response()->json(['message' => 'Dərs kilidli olduğu üçün test göndərilə bilməz.'], 403);
        }

        if ($quiz->attempt_limit !== null) {
            $usedAttempts = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('user_id', $user->id)
                ->count();
            if ($usedAttempts >= $quiz->attempt_limit) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Maksimum test cəhdi limitinə çatmısınız.'], 422);
                }

                return back()->withErrors(['quiz' => 'Maksimum test cəhdi limitinə çatmısınız.']);
            }
        }

        $validated = $request->validate([
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required'],
        ]);

        $normalized = [];
        foreach ($validated['answers'] as $questionId => $val) {
            $normalized[(int) $questionId] = is_array($val) ? $val : [$val];
        }

        $result = $this->learning->submitQuizAttempt($user, $quiz, $normalized);

        if ($request->expectsJson()) {
            return response()->json($result, 201);
        }

        return redirect()->route('quizzes.show', $quiz->id)->with('quiz_result', $result);
    }

    public function reviewPage(Request $request): View
    {
        $cards = ReviewCard::with('question.answers')
            ->where('user_id', $request->user()->id)
            ->where('due_at', '<=', now())
            ->orderBy('due_at')
            ->limit(20)
            ->get();

        return view('pages.review', ['cards' => $cards]);
    }

    public function dueReviews(Request $request): JsonResponse
    {
        $cards = ReviewCard::with('question.answers')
            ->where('user_id', $request->user()->id)
            ->where('due_at', '<=', now())
            ->orderBy('due_at')
            ->limit(20)
            ->get()
            ->map(fn (ReviewCard $card) => [
                'id' => $card->id,
                'due_at' => $card->due_at->toIso8601String(),
                'interval_days' => $card->interval_days,
                'ease' => $card->ease,
                'question' => [
                    'id' => $card->question->id,
                    'body' => $card->question->body,
                    'answers' => $card->question->answers->map->only(['id', 'body'])->values(),
                ],
            ]);

        return response()->json(['cards' => $cards]);
    }

    public function answerReview(Request $request, int $card): JsonResponse|RedirectResponse
    {
        $reviewCard = ReviewCard::with('question.answers')->findOrFail($card);
        if ($reviewCard->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Bu təkrar kartı sizə aid deyil (Forbidden).'], 403);
        }

        $validated = $request->validate([
            'answer_ids' => ['required', 'array', 'min:1'],
            'answer_ids.*' => ['integer'],
        ]);

        $chosen = collect($validated['answer_ids'])->map(fn ($v) => (int) $v)->sort()->values();
        $correct = $reviewCard->question->answers
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($v) => (int) $v)
            ->sort()
            ->values();

        $isCorrect = $chosen->all() === $correct->all();
        $updated = $this->learning->scheduleReviewCard($request->user()->id, $reviewCard->question_id, $isCorrect);

        $payload = [
            'is_correct' => $isCorrect,
            'explanation' => $reviewCard->question->explanation,
            'next_due_at' => $updated->due_at->toIso8601String(),
            'interval_days' => $updated->interval_days,
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return back()->with('review_feedback', $payload);
    }
}

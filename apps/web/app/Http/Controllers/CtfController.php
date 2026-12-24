<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Hint;
use App\Models\HintUnlock;
use App\Models\Submission;
use App\Models\Writeup;
use App\Services\AuditService;
use App\Services\FlagService;
use App\Services\GamificationService;
use App\Services\LearningService;
use App\Services\MarkdownService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CtfController extends Controller
{
    public function __construct(
        private FlagService $flags,
        private GamificationService $gamification,
        private AuditService $audit,
        private MarkdownService $markdown,
        private LearningService $learning,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $category = trim((string) $request->query('category', ''));

        $query = Challenge::with(['lesson.module', 'hints'])
            ->withCount(['submissions as solves_count' => fn ($q) => $q->where('is_correct', true)]);

        if ($category !== '') {
            $query->where('category', $category);
        }

        $challenges = $query->orderBy('difficulty')->orderBy('id')->get();
        $solvedIds = Submission::where('user_id', $user->id)
            ->where('is_correct', true)
            ->pluck('challenge_id')
            ->unique()
            ->all();

        $categories = Challenge::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalXp = $this->gamification->totalXp($user);
        $userSolves = count($solvedIds);

        if ($request->expectsJson()) {
            return response()->json([
                'challenges' => $challenges->map(fn (Challenge $c) => [
                    'id' => $c->id,
                    'slug' => $c->slug,
                    'lesson_code' => $c->lesson?->code,
                    'lesson_title' => $c->lesson?->title,
                    'category' => $c->category,
                    'difficulty' => $c->difficulty,
                    'points' => $c->points,
                    'flag_mode' => $c->flag_mode,
                    'solves_count' => (int) $c->solves_count,
                    'solved' => in_array($c->id, $solvedIds, true),
                ]),
                'total_xp' => $totalXp,
                'solved_count' => $userSolves,
            ]);
        }

        return view('pages.challenges', compact('challenges', 'solvedIds', 'categories', 'category', 'totalXp', 'userSolves'));
    }

    public function show(Request $request, string $slug)
    {
        $user = $request->user();
        $challenge = Challenge::with(['lesson.module', 'lesson.labs', 'hints'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Issue deterministic per-user dynamic HMAC flag record (plaintext never stored in DB)
        $this->flags->ensureIssued($challenge, $user);

        $solved = $this->gamification->hasSolved($user, $challenge);
        $unlockedHintIds = HintUnlock::where('user_id', $user->id)
            ->whereIn('hint_id', $challenge->hints->pluck('id'))
            ->pluck('hint_id')
            ->all();

        $submissions = Submission::where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->latest()
            ->limit(10)
            ->get();

        $solutionHtml = null;
        if ($solved && $challenge->lesson) {
            $solPath = rtrim((string) config('cyberlab.content_path'), '/')
                .DIRECTORY_SEPARATOR.$challenge->lesson->code
                .DIRECTORY_SEPARATOR.'solution.md';
            if (File::exists($solPath)) {
                $solutionHtml = $this->markdown->toSafeHtml(File::get($solPath));
            }
        }

        $writeups = Writeup::with('author')
            ->where('challenge_id', $challenge->id)
            ->where(function ($q) use ($user) {
                $q->where('status', 'approved')->orWhere('author_id', $user->id);
            })
            ->latest()
            ->get();

        $lab = $challenge->lesson?->labs->first();
        $labUnlocked = $challenge->lesson ? $this->learning->isLessonUnlocked($user, $challenge->lesson) : true;
        $promptSection = $challenge->lesson
            ? $challenge->lesson->sections()->where('kind', 'lab')->first()
            : null;
        $promptHtml = $promptSection ? $this->markdown->toSafeHtml($promptSection->body_md) : null;

        return view('pages.challenge', compact(
            'challenge',
            'solved',
            'unlockedHintIds',
            'submissions',
            'solutionHtml',
            'writeups',
            'lab',
            'labUnlocked',
            'promptHtml',
        ));
    }

    public function submit(Request $request, int $id)
    {
        $user = $request->user();
        $challenge = Challenge::with('hints')->findOrFail($id);

        $data = $request->validate([
            'flag' => ['required', 'string', 'max:256'],
        ]);

        $submittedFlag = trim($data['flag']);
        $submittedHash = $this->flags->hashSubmission($submittedFlag);
        $alreadySolved = $this->gamification->hasSolved($user, $challenge);
        $isCorrect = $this->flags->verify($challenge, $user, $submittedFlag);

        // Only store submitted_hash — never log or store plaintext flag!
        Submission::create([
            'challenge_id' => $challenge->id,
            'user_id' => $user->id,
            'is_correct' => $isCorrect,
            'submitted_hash' => $submittedHash,
            'ip' => $request->ip(),
        ]);

        $awardedXp = 0;
        $newBadges = [];

        if ($isCorrect && ! $alreadySolved) {
            $hintCost = (int) HintUnlock::where('user_id', $user->id)
                ->whereIn('hint_id', $challenge->hints->pluck('id'))
                ->join('hints', 'hints.id', '=', 'hint_unlocks.hint_id')
                ->sum('hints.cost');

            $awardedXp = max(10, $challenge->points - $hintCost);
            $this->gamification->awardXpOnce($user, 'challenge', $challenge->id, $awardedXp);
            $newBadges = $this->gamification->evaluateBadges($user)->pluck('title')->all();
        }

        $this->audit->record(
            $user->id,
            $isCorrect ? 'challenge.flag_correct' : 'challenge.flag_incorrect',
            'challenge',
            $challenge->id,
            $request,
            ['already_solved' => $alreadySolved, 'xp_awarded' => $awardedXp]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'is_correct' => $isCorrect,
                'already_solved' => $alreadySolved,
                'xp_awarded' => $awardedXp,
                'new_badges' => $newBadges,
                'message' => $isCorrect
                    ? ($alreadySolved ? 'Flag düzgündür (artıq həll etmisiniz).' : "Təbriklər! Flag düzgündür (+{$awardedXp} XP).")
                    : 'Flag səhvdir. Yenidən yoxlayın.',
            ], $isCorrect ? 200 : 422);
        }

        if ($isCorrect) {
            $msg = $alreadySolved
                ? 'Flag düzgündür (bu tapşırığı artıq həll etmisiniz).'
                : "Təbriklər! Flag düzgündür (+{$awardedXp} XP).";
            if (! empty($newBadges)) {
                $msg .= ' Yeni nişanlar: '.implode(', ', $newBadges).'.';
            }

            return back()->with('status', $msg);
        }

        return back()->withErrors(['flag' => 'Flag səhvdir. Yenidən yoxlayın.']);
    }

    public function unlockHint(Request $request, int $id)
    {
        $user = $request->user();
        $hint = Hint::with('challenge')->findOrFail($id);

        HintUnlock::firstOrCreate([
            'hint_id' => $hint->id,
            'user_id' => $user->id,
        ]);

        $this->audit->record(
            $user->id,
            'hint.unlocked',
            'hint',
            $hint->id,
            $request,
            ['challenge_id' => $hint->challenge_id, 'cost' => $hint->cost]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'hint_id' => $hint->id,
                'cost' => $hint->cost,
                'body' => $hint->body,
            ]);
        }

        return back()->with('status', "İpucu #{$hint->position} açıldı (XP endirimi: -{$hint->cost}).");
    }

    public function submitWriteup(Request $request, int $id)
    {
        $user = $request->user();
        $challenge = Challenge::findOrFail($id);

        if (! $this->gamification->hasSolved($user, $challenge)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Writeup yazmaq üçün əvvəlcə challenge-i həll edin.'], 403);
            }

            return back()->withErrors(['writeup' => 'Writeup yazmaq üçün əvvəlcə challenge-i həll edin.']);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'min:30', 'max:15000'],
        ]);

        $writeup = Writeup::create([
            'challenge_id' => $challenge->id,
            'author_id' => $user->id,
            'body' => $data['body'],
            'status' => 'pending',
        ]);

        $this->audit->record(
            $user->id,
            'writeup.submitted',
            'writeup',
            $writeup->id,
            $request,
            ['challenge_id' => $challenge->id]
        );

        if ($request->expectsJson()) {
            return response()->json(['writeup' => $writeup], 201);
        }

        return back()->with('status', 'Writeup təsdiq üçün müəllim panelinə göndərildi.');
    }

    public function leaderboard(Request $request)
    {
        $entries = $this->gamification->leaderboard(50);

        if ($request->expectsJson()) {
            return response()->json(['leaderboard' => $entries]);
        }

        return view('pages.leaderboard', compact('entries'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\GlossaryTerm;
use App\Models\Lesson;
use App\Models\LessonSection;
use App\Models\Note;
use App\Models\Progress;
use App\Models\ReviewCard;
use App\Models\XpEvent;
use App\Services\LearningService;
use App\Services\MarkdownService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function __construct(
        private readonly LearningService $learning,
        private readonly MarkdownService $markdown,
    ) {}

    public function home(): View
    {
        $lessonCount = Lesson::where('status', 'published')->count();
        $termCount = GlossaryTerm::count();

        return view('pages.home', [
            'lessonCount' => $lessonCount,
            'termCount' => $termCount,
        ]);
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $roadmap = $this->learning->getRoadmapForUser($user);

        $completedCount = Progress::where('user_id', $user->id)->where('state', 'completed')->count();
        $totalLessons = Lesson::where('status', 'published')->count();
        $dueReviews = ReviewCard::where('user_id', $user->id)->where('due_at', '<=', now())->count();
        $xp = XpEvent::where('user_id', $user->id)->sum('points');

        $nextLesson = Progress::query()
            ->with('lesson')
            ->where('user_id', $user->id)
            ->where('state', 'in_progress')
            ->latest('updated_at')
            ->first()?->lesson;

        if (! $nextLesson) {
            $nextLesson = Lesson::where('status', 'published')->orderBy('code')->first();
        }

        return view('pages.dashboard', [
            'roadmap' => $roadmap,
            'completedCount' => $completedCount,
            'totalLessons' => $totalLessons,
            'dueReviews' => $dueReviews,
            'xp' => $xp,
            'nextLesson' => $nextLesson,
        ]);
    }

    public function placementShow(): View
    {
        return view('pages.placement', ['questions' => $this->placementQuestions()]);
    }

    public function placementSubmit(Request $request): JsonResponse|RedirectResponse
    {
        $questions = $this->placementQuestions();
        $answers = $request->input('answers', []);
        $results = [];

        foreach ($questions as $q) {
            $results[$q['id']] = ($answers[$q['id']] ?? null) === $q['correct'];
        }

        $evaluation = $this->learning->evaluatePlacement($request->user(), $results);

        if ($request->expectsJson()) {
            return response()->json($evaluation);
        }

        return redirect()->route('roadmap')->with(
            'status',
            "İlkin səviyyə nəticəsi: {$evaluation['score_percent']}%. Tövsiyə olunan dərs: {$evaluation['recommended_lesson']}."
        );
    }

    public function roadmap(Request $request): View|JsonResponse
    {
        $roadmap = $this->learning->getRoadmapForUser($request->user());

        if ($request->expectsJson()) {
            return response()->json(['tracks' => $roadmap]);
        }

        return view('pages.roadmap', ['tracks' => $roadmap]);
    }

    public function showLesson(Request $request, string $id): View|JsonResponse
    {
        $lesson = $this->resolveLesson($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $lesson)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Əvvəlki ilkin tələb dərslərini tamamlamalısınız (Lesson locked).'], 403);
            }

            return redirect()->route('roadmap')->withErrors(['lesson' => 'Bu dərs ilkin tələblər tamamlanmadığı üçün kilidlidir.']);
        }

        $lesson->load(['module', 'sections', 'quiz.questions.answers', 'labs', 'challenges']);

        $progress = Progress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['state' => 'in_progress', 'last_section_id' => $lesson->sections->first()?->id]
        );

        $note = Note::where('user_id', $user->id)->where('lesson_id', $lesson->id)->first();
        $bookmarkedIds = Bookmark::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->pluck('section_id')
            ->all();

        $sections = $lesson->sections->map(fn (LessonSection $s) => [
            'id' => $s->id,
            'kind' => $s->kind,
            'position' => $s->position,
            'body_md' => $s->body_md,
            'body_html' => $this->markdown->toSafeHtml($s->body_md),
            'bookmarked' => in_array($s->id, $bookmarkedIds, true),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'lesson' => [
                    'id' => $lesson->id,
                    'code' => $lesson->code,
                    'slug' => $lesson->slug,
                    'title' => $lesson->title,
                    'difficulty' => $lesson->difficulty,
                    'est_minutes' => $lesson->est_minutes,
                    'version' => $lesson->version,
                    'module' => $lesson->module->only(['code', 'slug', 'title']),
                ],
                'sections' => $sections->values(),
                'progress' => $progress->only(['state', 'last_section_id', 'completed_at']),
                'note' => $note?->body ?? '',
                'quiz_id' => $lesson->quiz?->id,
                'labs' => $lesson->labs->map->only(['id', 'slug', 'runtime', 'ttl_minutes']),
            ]);
        }

        $activeIndex = max(0, (int) $request->query('section', 0));
        if ($activeIndex >= $sections->count()) {
            $activeIndex = max(0, $sections->count() - 1);
        }

        return view('pages.lesson', [
            'lesson' => $lesson,
            'sections' => $sections->values(),
            'activeIndex' => $activeIndex,
            'progress' => $progress,
            'note' => $note?->body ?? '',
        ]);
    }

    public function updateProgress(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $lesson = $this->resolveLesson($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $lesson)) {
            return response()->json(['message' => 'Kilidli dərs üçün proqres yazıla bilməz.'], 403);
        }

        $validated = $request->validate([
            'state' => ['required', 'in:not_started,in_progress,completed'],
            'last_section_id' => ['nullable', 'integer'],
        ]);

        $lastSectionId = $validated['last_section_id'] ?? null;
        if ($lastSectionId !== null) {
            $belongs = LessonSection::where('id', $lastSectionId)->where('lesson_id', $lesson->id)->exists();
            if (! $belongs) {
                return response()->json(['message' => 'Bölmə bu dərsə aid deyil.'], 422);
            }
        }

        $progress = Progress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            [
                'state' => $validated['state'],
                'last_section_id' => $lastSectionId,
                'completed_at' => $validated['state'] === 'completed' ? now() : null,
            ]
        );

        if ($validated['state'] === 'completed') {
            $awarded = XpEvent::where('user_id', $user->id)
                ->where('source_type', 'lesson')
                ->where('source_id', $lesson->id)
                ->exists();
            if (! $awarded) {
                XpEvent::create([
                    'user_id' => $user->id,
                    'source_type' => 'lesson',
                    'source_id' => $lesson->id,
                    'points' => 30,
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['progress' => $progress]);
        }

        return back()->with('status', 'Dərs proqresi yeniləndi.');
    }

    public function saveNote(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $lesson = $this->resolveLesson($id);
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:20000'],
        ]);

        $note = Note::updateOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
            ['body' => $validated['body']]
        );

        if ($request->expectsJson()) {
            return response()->json(['note' => $note]);
        }

        return back()->with('status', 'Qeyd yadda saxlanıldı.');
    }

    public function toggleBookmark(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $lesson = $this->resolveLesson($id);
        $validated = $request->validate([
            'section_id' => ['required', 'integer'],
        ]);

        $section = LessonSection::where('id', $validated['section_id'])
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        $existing = Bookmark::where('user_id', $request->user()->id)
            ->where('lesson_id', $lesson->id)
            ->where('section_id', $section->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id' => $request->user()->id,
                'lesson_id' => $lesson->id,
                'section_id' => $section->id,
            ]);
            $bookmarked = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['bookmarked' => $bookmarked]);
        }

        return back()->with('status', $bookmarked ? 'Əlfəcin əlavə edildi.' : 'Əlfəcin silindi.');
    }

    public function search(Request $request): JsonResponse|View
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:100'],
        ]);

        $query = trim($validated['q']);
        $escaped = addcslashes($query, '%_\\');
        $pattern = "%{$escaped}%";

        $lessons = Lesson::query()
            ->where('status', 'published')
            ->where(function ($builder) use ($pattern) {
                $builder->where('title', 'like', $pattern)
                    ->orWhere('code', 'like', $pattern)
                    ->orWhereHas('sections', fn ($q) => $q->where('body_md', 'like', $pattern));
            })
            ->select(['id', 'code', 'slug', 'title', 'difficulty', 'est_minutes'])
            ->limit(20)
            ->get();

        $terms = GlossaryTerm::query()
            ->where('term', 'like', $pattern)
            ->orWhere('translation', 'like', $pattern)
            ->orWhere('definition', 'like', $pattern)
            ->limit(20)
            ->get(['id', 'term', 'translation', 'definition']);

        if ($request->expectsJson()) {
            return response()->json([
                'query' => $query,
                'lessons' => $lessons,
                'glossary_terms' => $terms,
            ]);
        }

        return view('pages.search', [
            'query' => $query,
            'lessons' => $lessons,
            'terms' => $terms,
        ]);
    }

    public function glossary(Request $request): View
    {
        $filter = trim((string) $request->query('q', ''));
        $termsQuery = GlossaryTerm::query()->orderBy('term');
        if ($filter !== '') {
            $pattern = '%'.addcslashes($filter, '%_\\').'%';
            $termsQuery->where(function ($q) use ($pattern) {
                $q->where('term', 'like', $pattern)
                    ->orWhere('translation', 'like', $pattern)
                    ->orWhere('definition', 'like', $pattern);
            });
        }

        return view('pages.glossary', [
            'terms' => $termsQuery->get(),
            'filter' => $filter,
        ]);
    }

    public function cheatsheets(): View
    {
        $sections = LessonSection::query()
            ->with('lesson')
            ->where('kind', 'cheatsheet')
            ->get()
            ->map(fn (LessonSection $s) => [
                'lesson' => $s->lesson,
                'html' => $this->markdown->toSafeHtml($s->body_md),
            ]);

        return view('pages.cheatsheets', ['items' => $sections]);
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load('badges');
        $xp = XpEvent::where('user_id', $user->id)->sum('points');
        $sessions = $user->userSessions()->latest()->limit(10)->get();

        return view('pages.profile', [
            'user' => $user,
            'xp' => $xp,
            'sessions' => $sessions,
        ]);
    }

    private function resolveLesson(string $idOrSlug): Lesson
    {
        return Lesson::query()
            ->where('status', 'published')
            ->where(function ($q) use ($idOrSlug) {
                if (ctype_digit($idOrSlug)) {
                    $q->where('id', (int) $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug)->orWhere('code', strtoupper($idOrSlug));
                }
            })
            ->firstOrFail();
    }

    private function placementQuestions(): array
    {
        return [
            [
                'id' => 'q1',
                'prompt' => 'CPU (Mərkəzi Prosessor) proqram təlimatlarını hansı dövr (cycle) ilə icra edir?',
                'options' => ['a' => 'Fetch-Decode-Execute', 'b' => 'Compile-Link-Boot', 'c' => 'Ping-ARP-NAT'],
                'correct' => 'a',
            ],
            [
                'id' => 'q2',
                'prompt' => 'Onaltılıq (Hexadecimal) sistemdə `0xFF` onluq (decimal) sistemdə neçədir?',
                'options' => ['a' => '128', 'b' => '255', 'c' => '256'],
                'correct' => 'b',
            ],
            [
                'id' => 'q3',
                'prompt' => 'UEFI Secure Boot əsasən nəyi yoxlayır?',
                'options' => ['a' => 'RAM tezliyini', 'b' => 'Bootloader və kernelin kriptoqrafik imzasını', 'c' => 'DNS keşini'],
                'correct' => 'b',
            ],
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Lab;
use App\Models\LabEvent;
use App\Models\LabInstance;
use App\Models\User;
use App\Models\XpEvent;
use App\Services\AuditService;
use App\Services\FlagService;
use App\Services\LearningService;
use App\Services\MarkdownService;
use App\Services\OrchestratorClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LabController extends Controller
{
    public function __construct(
        private readonly OrchestratorClient $orchestrator,
        private readonly LearningService $learning,
        private readonly MarkdownService $markdown,
        private readonly AuditService $audit,
    ) {}

    public function show(Request $request, int $id): View
    {
        $lab = Lab::with(['lesson.module', 'lesson.sections', 'lesson.challenges.hints'])->findOrFail($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $lab->lesson)) {
            abort(403, 'Bu lab əvvəlki dərs tamamlanmadığı üçün kilidlidir.');
        }

        $instance = LabInstance::query()
            ->where('lab_id', $lab->id)
            ->where('user_id', $user->id)
            ->where('status', 'running')
            ->latest('id')
            ->first();

        $labSection = $lab->lesson->sections->firstWhere('kind', 'lab');
        $instructionsHtml = $labSection
            ? $this->markdown->toSafeHtml($labSection->body_md)
            : '<p>Lab təlimatlarını diqqətlə izləyin və terminalda əmrləri sınaqdan keçirin.</p>';

        $extendedOnce = $instance
            ? LabEvent::where('lab_instance_id', $instance->id)->where('type', 'extended')->exists()
            : false;

        $hints = $lab->lesson->challenges->flatMap->hints->sortBy('position')->values();

        return view('pages.lab', [
            'lab' => $lab,
            'instance' => $instance,
            'instructionsHtml' => $instructionsHtml,
            'extendedOnce' => $extendedOnce,
            'hints' => $hints,
        ]);
    }

    public function start(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $lab = Lab::with('lesson')->findOrFail($id);
        $user = $request->user();

        if (! $this->learning->isLessonUnlocked($user, $lab->lesson)) {
            return response()->json(['message' => 'Əvvəlki ilkin tələb dərslərini tamamlamalısınız.'], 403);
        }

        $lockedOutcome = DB::transaction(function () use ($user, $lab): array {
            // Row-level lock serializes parallel Start requests for the same user on PostgreSQL.
            User::query()->whereKey($user->id)->lockForUpdate()->first();

            $existing = LabInstance::query()
                ->where('lab_id', $lab->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['starting', 'running'])
                ->where('expires_at', '>', now())
                ->first();

            if ($existing) {
                return ['state' => 'reused', 'instance' => $existing];
            }

            $activeCount = LabInstance::query()
                ->where('user_id', $user->id)
                ->whereIn('status', ['starting', 'running'])
                ->count();

            if ($activeCount >= config('cyberlab.max_active_labs_per_user', 2)) {
                return ['state' => 'limit_reached'];
            }

            $instance = LabInstance::create([
                'lab_id' => $lab->id,
                'user_id' => $user->id,
                'status' => 'starting',
                'started_at' => now(),
                'expires_at' => now()->addMinutes($lab->ttl_minutes),
            ]);

            return ['state' => 'created', 'instance' => $instance];
        });

        if ($lockedOutcome['state'] === 'reused') {
            $existing = $lockedOutcome['instance'];
            if ($request->expectsJson()) {
                return response()->json(['instance' => $existing, 'reused' => true]);
            }

            return redirect()->route('labs.show', $lab->id);
        }

        if ($lockedOutcome['state'] === 'limit_reached') {
            $msg = 'Eyni vaxtda aktiv lab limitinə çatmısınız. Əvvəl mövcud labı dayandırın.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->withErrors(['lab' => $msg]);
        }

        /** @var LabInstance $instance */
        $instance = $lockedOutcome['instance'];

        try {
            $remote = $this->orchestrator->startInstance($instance, $lab);
            $instance->forceFill([
                'status' => $remote['status'] ?? 'running',
                'container_ref' => $remote['container_ref'] ?? null,
                'network_ref' => $remote['network_ref'] ?? null,
                'expires_at' => ! empty($remote['expires_at']) ? $remote['expires_at'] : now()->addMinutes($lab->ttl_minutes),
            ])->save();
        } catch (\Throwable $e) {
            $instance->forceFill(['status' => 'failed'])->save();
            LabEvent::create([
                'lab_instance_id' => $instance->id,
                'type' => 'start_failed',
                'payload' => ['error' => $e->getMessage()],
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Lab işə salına bilmədi.'], 503);
            }

            return back()->withErrors(['lab' => 'Lab işə salınarkən xəta baş verdi.']);
        }

        LabEvent::create([
            'lab_instance_id' => $instance->id,
            'type' => 'started',
            'payload' => ['runtime' => $lab->runtime],
        ]);
        $this->audit->record($user->id, 'lab.started', LabInstance::class, $instance->id, $request);

        if ($request->expectsJson()) {
            return response()->json(['instance' => $instance], 201);
        }

        return redirect()->route('labs.show', $lab->id)->with('status', 'Lab instansiyası uğurla işə salındı.');
    }

    public function stop(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $instance = LabInstance::findOrFail($id);
        $this->authorizeInstance($request, $instance);

        if ($instance->status !== 'stopped') {
            try {
                $this->orchestrator->stopInstance($instance);
            } catch (\Throwable) {
                // Konteyner artıq silinmiş ola bilər; DB vəziyyətini yeniləyirik
            }

            $instance->forceFill(['status' => 'stopped'])->save();
            LabEvent::create(['lab_instance_id' => $instance->id, 'type' => 'stopped']);
            $this->audit->record($request->user()->id, 'lab.stopped', LabInstance::class, $instance->id, $request);
        }

        if ($request->expectsJson()) {
            return response()->json(['instance' => $instance]);
        }

        return redirect()->route('labs.show', $instance->lab_id)->with('status', 'Lab dayandırıldı və təmizləndi.');
    }

    public function reset(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $instance = LabInstance::with('lab.lesson')->findOrFail($id);
        $this->authorizeInstance($request, $instance);

        if ($instance->status !== 'running') {
            return response()->json(['message' => 'Yalnız aktiv lab sıfırlana bilər.'], 422);
        }

        $remote = $this->orchestrator->resetInstance($instance, $instance->lab);
        $instance->forceFill([
            'container_ref' => $remote['container_ref'] ?? $instance->container_ref,
            'network_ref' => $remote['network_ref'] ?? $instance->network_ref,
            'expires_at' => now()->addMinutes($instance->lab->ttl_minutes),
        ])->save();

        LabEvent::create(['lab_instance_id' => $instance->id, 'type' => 'reset']);
        $this->audit->record($request->user()->id, 'lab.reset', LabInstance::class, $instance->id, $request);

        if ($request->expectsJson()) {
            return response()->json(['instance' => $instance]);
        }

        return redirect()->route('labs.show', $instance->lab_id)->with('status', 'Lab təmiz vəziyyətə sıfırlandı.');
    }

    public function extend(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $instance = LabInstance::with('lab')->findOrFail($id);
        $this->authorizeInstance($request, $instance);

        if ($instance->status !== 'running') {
            return response()->json(['message' => 'Yalnız aktiv labın vaxtı uzadıla bilər.'], 422);
        }

        $alreadyExtended = LabEvent::where('lab_instance_id', $instance->id)
            ->where('type', 'extended')
            ->exists();

        if ($alreadyExtended) {
            $msg = 'Lab müddəti yalnız bir dəfə uzadıla bilər.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->withErrors(['lab' => $msg]);
        }

        $newExpiry = $instance->expires_at->copy()->addMinutes(30);
        $instance->forceFill(['expires_at' => $newExpiry])->save();
        LabEvent::create([
            'lab_instance_id' => $instance->id,
            'type' => 'extended',
            'payload' => ['added_minutes' => 30],
        ]);
        $this->audit->record($request->user()->id, 'lab.extended', LabInstance::class, $instance->id, $request);

        if ($request->expectsJson()) {
            return response()->json(['instance' => $instance, 'expires_at' => $newExpiry->toIso8601String()]);
        }

        return back()->with('status', 'Lab müddəti 30 dəqiqə uzadıldı.');
    }

    public function terminal(Request $request, int $id): JsonResponse
    {
        $instance = LabInstance::with('lab')->findOrFail($id);
        $this->authorizeInstance($request, $instance);

        if ($instance->status !== 'running' || empty($instance->container_ref)) {
            return response()->json(['message' => 'Lab aktiv deyil.'], 422);
        }

        $ticket = $this->orchestrator->generateTerminalTicket($instance, $request->user());

        return response()->json([
            'instance_id' => $instance->id,
            'runtime' => $instance->lab->runtime,
            'ticket' => $ticket,
            'ws_path' => "/ws/lab-instances/{$instance->id}/terminal?token={$ticket}",
            'expires_in' => 120,
        ]);
    }

    public function verify(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $instance = LabInstance::with('lab')->findOrFail($id);
        $this->authorizeInstance($request, $instance);

        if ($instance->status !== 'running' || empty($instance->container_ref)) {
            return response()->json(['message' => 'Yoxlama üçün lab aktiv olmalıdır.'], 422);
        }

        $result = $this->orchestrator->verifyInstance($instance);
        $passed = (bool) ($result['passed'] ?? false);

        LabEvent::create([
            'lab_instance_id' => $instance->id,
            'type' => $passed ? 'verified_passed' : 'verified_failed',
            'payload' => ['exit_code' => $result['exit_code'] ?? 1],
        ]);

        if ($passed) {
            $alreadyAwarded = XpEvent::where('user_id', $request->user()->id)
                ->where('source_type', 'lab')
                ->where('source_id', $instance->lab_id)
                ->exists();

            if (! $alreadyAwarded) {
                XpEvent::create([
                    'user_id' => $request->user()->id,
                    'source_type' => 'lab',
                    'source_id' => $instance->lab_id,
                    'points' => 75,
                ]);
            }

            $challenge = Challenge::where('lesson_id', $instance->lab->lesson_id)->first();
            if ($challenge) {
                $flagService = app(FlagService::class);
                $flagService->ensureIssued($challenge, $request->user());
                $result['flag'] = $flagService->derivePlaintextFlag($challenge, $request->user());
                $result['challenge_slug'] = $challenge->slug;
            }
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('verify_result', $result);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $instances = LabInstance::with(['lab:id,slug,runtime,image', 'user:id,name,email'])
            ->latest('id')
            ->paginate(25);

        return response()->json($instances);
    }

    private function authorizeInstance(Request $request, LabInstance $instance): void
    {
        $user = $request->user();
        if ($instance->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403, 'Bu lab instansiyası sizə aid deyil (Forbidden).');
        }
    }
}

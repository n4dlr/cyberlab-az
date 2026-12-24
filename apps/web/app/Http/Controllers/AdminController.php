<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Challenge;
use App\Models\Event;
use App\Models\LabInstance;
use App\Models\Lesson;
use App\Models\User;
use App\Services\AuditService;
use App\Services\ContentImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private readonly ContentImportService $importer,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): View
    {
        $capabilities = null;
        try {
            $resp = Http::timeout(2)
                ->withHeaders(['X-Service-Token' => config('cyberlab.orchestrator_token')])
                ->get(rtrim((string) config('cyberlab.orchestrator_url'), '/').'/v1/capabilities');
            if ($resp->ok()) {
                $capabilities = $resp->json();
            }
        } catch (\Throwable) {
            $capabilities = null;
        }

        return view('pages.admin', [
            'lessonCount' => Lesson::count(),
            'challengeCount' => Challenge::count(),
            'userCount' => User::count(),
            'activeLabCount' => LabInstance::whereIn('status', ['starting', 'running'])->count(),
            'users' => User::latest('id')->limit(25)->get(),
            'events' => Event::withCount('challenges')->latest('starts_at')->limit(10)->get(),
            'logs' => AuditLog::with('actor')->latest()->limit(30)->get(),
            'capabilities' => $capabilities,
        ]);
    }

    public function updateUserRole(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $target = User::findOrFail($id);
        $data = $request->validate([
            'role' => ['required', 'in:student,instructor,admin'],
        ]);

        $target->update(['role' => $data['role']]);
        $this->audit->record($request->user()->id, 'admin.user_role_updated', User::class, $target->id, $request, ['role' => $data['role']]);

        if ($request->expectsJson()) {
            return response()->json(['user' => $target]);
        }

        return back()->with('status', "{$target->email} rolu yeniləndi: {$data['role']}.");
    }

    public function toggleUserDisabled(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $target = User::findOrFail($id);
        if ($target->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Öz hesabınızı deaktiv edə bilməzsiniz.']);
        }

        $target->update(['disabled_at' => $target->disabled_at ? null : now()]);
        $this->audit->record(
            $request->user()->id,
            $target->disabled_at ? 'admin.user_disabled' : 'admin.user_enabled',
            User::class,
            $target->id,
            $request
        );

        if ($request->expectsJson()) {
            return response()->json(['user' => $target]);
        }

        return back()->with('status', $target->disabled_at ? "{$target->email} deaktiv edildi." : "{$target->email} aktivləşdirildi.");
    }

    public function createEvent(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'scoring_mode' => ['required', 'in:static,dynamic'],
        ]);

        $event = Event::create([
            'title' => $data['title'],
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'scoring_mode' => $data['scoring_mode'],
            'freeze_at' => null,
        ]);

        $this->audit->record($request->user()->id, 'admin.event_created', Event::class, $event->id, $request, ['title' => $event->title]);

        if ($request->expectsJson()) {
            return response()->json(['event' => $event], 201);
        }

        return back()->with('status', "CTF yarışı yaradıldı: {$event->title}");
    }

    public function importContent(Request $request): JsonResponse|RedirectResponse
    {
        $stats = $this->importer->importFromDirectory();
        $this->audit->record($request->user()->id, 'admin.content_import', null, null, $request, $stats);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Məzmun uğurla import edildi.',
                'stats' => $stats,
            ]);
        }

        return back()->with('status', 'Məzmun uğurla import edildi: '.json_encode($stats, JSON_UNESCAPED_UNICODE));
    }

    public function auditLogs(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['nullable', 'string', 'max:80'],
            'actor_id' => ['nullable', 'integer'],
        ]);

        $query = AuditLog::with('actor:id,name,email,role')->latest();

        if (! empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }
        if (! empty($validated['actor_id'])) {
            $query->where('actor_id', (int) $validated['actor_id']);
        }

        return response()->json($query->paginate(25));
    }
}

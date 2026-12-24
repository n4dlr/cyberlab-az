<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;
use App\Models\TeamMember;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $myTeams = Team::with(['owner', 'users'])
            ->whereHas('members', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        $events = Event::withCount('challenges')
            ->orderByDesc('starts_at')
            ->limit(10)
            ->get();

        $allTeams = Team::withCount('members')
            ->orderByDesc('members_count')
            ->limit(25)
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'my_teams' => $myTeams,
                'teams' => $allTeams,
                'events' => $events,
            ]);
        }

        return view('pages.teams', compact('myTeams', 'allTeams', 'events'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', 'unique:teams,name'],
        ]);

        $inviteCode = strtoupper(Str::random(10));
        $inviteHash = hash('sha256', $inviteCode);

        $team = DB::transaction(function () use ($user, $data, $inviteHash) {
            $team = Team::create([
                'name' => $data['name'],
                'invite_code_hash' => $inviteHash,
                'owner_id' => $user->id,
            ]);

            TeamMember::create([
                'team_id' => $team->id,
                'user_id' => $user->id,
                'role' => 'owner',
            ]);

            return $team;
        });

        $this->audit->record(
            $user->id,
            'team.created',
            'team',
            $team->id,
            $request,
            ['name' => $team->name]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'team' => $team,
                'invite_code' => $inviteCode,
                'message' => 'Komanda yaradıldı.',
            ], 201);
        }

        return back()->with('status', "Komanda yaradıldı: {$team->name}. Dəvət kodu (bir dəfə göstərilir): {$inviteCode}");
    }

    public function join(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'invite_code' => ['required', 'string', 'min:6', 'max:32'],
        ]);

        $inviteHash = hash('sha256', strtoupper(trim($data['invite_code'])));
        $team = Team::where('invite_code_hash', $inviteHash)->first();

        if (! $team) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Dəvət kodu yanlışdır.'], 422);
            }

            return back()->withErrors(['invite_code' => 'Dəvət kodu yanlışdır.']);
        }

        TeamMember::firstOrCreate(
            ['team_id' => $team->id, 'user_id' => $user->id],
            ['role' => 'member']
        );

        $this->audit->record(
            $user->id,
            'team.joined',
            'team',
            $team->id,
            $request,
            ['name' => $team->name]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'team' => $team,
                'message' => "Komandaya qoşuldunuz: {$team->name}",
            ]);
        }

        return back()->with('status', "Komandaya uğurla qoşuldunuz: {$team->name}");
    }
}

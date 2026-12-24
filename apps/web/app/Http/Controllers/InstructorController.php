<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\LabInstance;
use App\Models\Submission;
use App\Models\User;
use App\Models\Writeup;
use App\Services\AuditService;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request)
    {
        $studentsCount = User::where('role', User::ROLE_STUDENT)->count();
        $challengesCount = Challenge::count();
        $totalSolves = Submission::where('is_correct', true)->count();
        $activeLabs = LabInstance::whereIn('status', ['starting', 'running'])->count();

        $pendingWriteups = Writeup::with(['challenge.lesson', 'author'])
            ->where('status', 'pending')
            ->latest()
            ->limit(25)
            ->get();

        $topChallenges = Challenge::with('lesson')
            ->withCount([
                'submissions as total_attempts',
                'submissions as correct_solves' => fn ($q) => $q->where('is_correct', true),
            ])
            ->orderByDesc('correct_solves')
            ->limit(15)
            ->get();

        return view('pages.instructor', compact(
            'studentsCount',
            'challengesCount',
            'totalSolves',
            'activeLabs',
            'pendingWriteups',
            'topChallenges',
        ));
    }

    public function reviewWriteup(Request $request, int $id)
    {
        $writeup = Writeup::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $writeup->update(['status' => $data['status']]);
        $this->audit->record(
            $request->user()->id,
            'writeup.reviewed',
            'writeup',
            $writeup->id,
            $request,
            ['status' => $data['status']]
        );

        return back()->with('status', 'Writeup statusu yeniləndi: '.$data['status']);
    }
}

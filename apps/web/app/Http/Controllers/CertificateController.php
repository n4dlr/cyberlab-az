<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Progress;
use App\Models\Submission;
use App\Services\GamificationService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function __construct(private GamificationService $gamification) {}

    public function show(Request $request)
    {
        $user = $request->user();
        $totalLessons = Lesson::count();
        $completedLessons = Progress::where('user_id', $user->id)->where('state', 'completed')->count();
        $solvedCtfs = Submission::where('user_id', $user->id)->where('is_correct', true)->distinct('challenge_id')->count('challenge_id');
        $totalXp = $this->gamification->totalXp($user);

        $secret = (string) config('cyberlab.flag_hmac_secret', 'change-me-flag-hmac-secret-32bytes');
        $verifyCode = strtoupper(substr(hash_hmac('sha256', "cert:{$user->id}:{$completedLessons}:{$solvedCtfs}", $secret), 0, 12));

        return view('pages.certificate', compact(
            'user',
            'totalLessons',
            'completedLessons',
            'solvedCtfs',
            'totalXp',
            'verifyCode',
        ));
    }
}

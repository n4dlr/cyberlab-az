<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\XpEvent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public const DEFAULT_BADGES = [
        [
            'slug' => 'first-blood',
            'title' => 'İlk Flag (First Blood)',
            'rule' => ['type' => 'challenge_solves', 'threshold' => 1, 'description' => 'İlk CTF tapşırığını düzgün həll et.'],
        ],
        [
            'slug' => 'blue-defender-5',
            'title' => 'Müdafiəçi (5 CTF)',
            'rule' => ['type' => 'challenge_solves', 'threshold' => 5, 'description' => 'Ən azı 5 CTF tapşırığını həll et.'],
        ],
        [
            'slug' => 'soc-analyst-10',
            'title' => 'SOC Analitiki (10 CTF)',
            'rule' => ['type' => 'challenge_solves', 'threshold' => 10, 'description' => 'Ən azı 10 CTF tapşırığını həll et.'],
        ],
        [
            'slug' => 'xp-500',
            'title' => '500 XP Ustası',
            'rule' => ['type' => 'total_xp', 'threshold' => 500, 'description' => 'Ümumilikdə 500 XP topla.'],
        ],
        [
            'slug' => 'xp-1500',
            'title' => '1500 XP Peşəkarı',
            'rule' => ['type' => 'total_xp', 'threshold' => 1500, 'description' => 'Ümumilikdə 1500 XP topla.'],
        ],
    ];

    public function ensureDefaultBadges(): void
    {
        foreach (self::DEFAULT_BADGES as $badge) {
            Badge::updateOrCreate(
                ['slug' => $badge['slug']],
                ['title' => $badge['title'], 'rule' => $badge['rule']]
            );
        }
    }

    public function awardXpOnce(User $user, string $sourceType, int $sourceId, int $points): ?XpEvent
    {
        if ($points <= 0) {
            return null;
        }

        $existing = XpEvent::where('user_id', $user->id)
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->first();

        if ($existing) {
            return null;
        }

        return XpEvent::create([
            'user_id' => $user->id,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'points' => $points,
        ]);
    }

    public function totalXp(User $user): int
    {
        return (int) XpEvent::where('user_id', $user->id)->sum('points');
    }

    public function solvedChallengeCount(User $user): int
    {
        return (int) Submission::where('user_id', $user->id)
            ->where('is_correct', true)
            ->distinct('challenge_id')
            ->count('challenge_id');
    }

    public function hasSolved(User $user, Challenge $challenge): bool
    {
        return Submission::where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->where('is_correct', true)
            ->exists();
    }

    /**
     * Evaluates and awards any newly earned badges.
     *
     * @return Collection<int, Badge>
     */
    public function evaluateBadges(User $user): Collection
    {
        $this->ensureDefaultBadges();

        $totalXp = $this->totalXp($user);
        $solves = $this->solvedChallengeCount($user);
        $ownedIds = UserBadge::where('user_id', $user->id)->pluck('badge_id')->all();

        $awarded = collect();
        foreach (Badge::all() as $badge) {
            if (in_array($badge->id, $ownedIds, true)) {
                continue;
            }

            $rule = $badge->rule ?? [];
            $type = $rule['type'] ?? '';
            $threshold = (int) ($rule['threshold'] ?? PHP_INT_MAX);

            $earned = match ($type) {
                'challenge_solves' => $solves >= $threshold,
                'total_xp' => $totalXp >= $threshold,
                default => false,
            };

            if ($earned) {
                UserBadge::create([
                    'user_id' => $user->id,
                    'badge_id' => $badge->id,
                    'awarded_at' => now(),
                ]);
                $awarded->push($badge);
            }
        }

        return $awarded;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function leaderboard(int $limit = 50): Collection
    {
        $xpSub = DB::table('xp_events')
            ->select('user_id', DB::raw('COALESCE(SUM(points), 0) as total_xp'))
            ->groupBy('user_id');

        $solveSub = DB::table('submissions')
            ->select('user_id', DB::raw('COUNT(DISTINCT challenge_id) as solves'))
            ->where('is_correct', true)
            ->groupBy('user_id');

        return User::query()
            ->whereNull('disabled_at')
            ->leftJoinSub($xpSub, 'xp', 'xp.user_id', '=', 'users.id')
            ->leftJoinSub($solveSub, 'sv', 'sv.user_id', '=', 'users.id')
            ->select([
                'users.id',
                'users.name',
                'users.role',
                DB::raw('COALESCE(xp.total_xp, 0) as total_xp'),
                DB::raw('COALESCE(sv.solves, 0) as solves'),
            ])
            ->orderByDesc('total_xp')
            ->orderByDesc('sv.solves')
            ->orderBy('users.id')
            ->limit($limit)
            ->get()
            ->values()
            ->map(function ($row, $idx) {
                return [
                    'rank' => $idx + 1,
                    'user_id' => (int) $row->id,
                    'name' => $row->name,
                    'role' => $row->role,
                    'total_xp' => (int) $row->total_xp,
                    'solves' => (int) $row->solves,
                ];
            });
    }
}

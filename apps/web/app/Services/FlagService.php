<?php

namespace App\Services;

use App\Models\Challenge;
use App\Models\Flag;
use App\Models\User;

class FlagService
{
    private function secret(): string
    {
        return (string) config('cyberlab.flag_hmac_secret', 'change-me-flag-hmac-secret-32bytes');
    }

    /**
     * Generates deterministic per-user dynamic flag without persisting plaintext.
     * Format: CYBERLAB{<slug>_<16-hex-hmac>}
     */
    public function derivePlaintextFlag(Challenge $challenge, User $user): string
    {
        $slugPart = preg_replace('/[^a-z0-9_-]/i', '', $challenge->slug) ?: 'chal';
        $sig = hash_hmac(
            'sha256',
            "flag:{$challenge->id}:{$challenge->slug}:user:{$user->id}",
            $this->secret()
        );

        return 'CYBERLAB{'.strtolower($slugPart).'_'.substr($sig, 0, 16).'}';
    }

    /**
     * Computes HMAC hash for DB storage and constant-time comparison.
     */
    public function hashSubmission(string $candidateFlag): string
    {
        return hash_hmac('sha256', trim($candidateFlag), $this->secret());
    }

    /**
     * Issues (or fetches existing) Flag record storing only HMAC digest.
     */
    public function ensureIssued(Challenge $challenge, User $user): Flag
    {
        $plaintext = $this->derivePlaintextFlag($challenge, $user);
        $hmac = $this->hashSubmission($plaintext);

        return Flag::firstOrCreate(
            [
                'challenge_id' => $challenge->id,
                'user_id' => $user->id,
            ],
            [
                'flag_hmac' => $hmac,
                'issued_at' => now(),
            ]
        );
    }

    /**
     * Verifies candidate flag against user's dynamic HMAC flag in constant time.
     */
    public function verify(Challenge $challenge, User $user, string $candidateFlag): bool
    {
        $flag = $this->ensureIssued($challenge, $user);
        $submittedHmac = $this->hashSubmission($candidateFlag);

        return hash_equals($flag->flag_hmac, $submittedHmac);
    }
}

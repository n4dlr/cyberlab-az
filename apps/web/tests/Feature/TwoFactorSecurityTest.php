<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoFactorSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_2fa_session_cannot_bypass_via_setup_or_enable(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();

        $user = User::factory()->admin()->create([
            'password_hash' => Hash::make('StrongPass123!'),
            'totp_secret' => $secret,
            'ethics_accepted_at' => now(),
        ]);

        // Attacker knows password, logs in, 2fa_verified is FALSE
        $this->post('/auth/login', [
            'email' => $user->email,
            'password' => 'StrongPass123!',
        ])->assertRedirect(route('2fa.verify.view'));

        // Attempting to visit /2fa/setup MUST return 403
        $this->get('/2fa/setup')->assertStatus(403);

        // Attempting to call /auth/2fa/enable MUST return 403
        $attackerSecret = $totp->generateSecret();
        $attackerCode = $totp->generateCodeAt($attackerSecret, (int) floor(time() / 30));
        $this->postJson('/auth/2fa/enable', [
            'secret' => $attackerSecret,
            'code' => $attackerCode,
        ])->assertStatus(403);

        // Original secret must remain unchanged
        $this->assertEquals($secret, $user->fresh()->totp_secret);
    }

    public function test_client_supplied_secret_is_ignored_and_replay_is_rejected(): void
    {
        $totp = app(TotpService::class);
        $user = User::factory()->create([
            'ethics_accepted_at' => now(),
        ]);

        // Request server-generated pending secret
        $setup = $this->actingAs($user)
            ->postJson('/auth/2fa/enable')
            ->assertOk()
            ->json();

        $serverSecret = $setup['secret'];
        $attackerSecret = $totp->generateSecret();
        $attackerCode = $totp->generateCodeAt($attackerSecret, (int) floor(time() / 30));

        // Sending attacker's secret + attacker's code MUST fail
        $this->actingAs($user)
            ->postJson('/auth/2fa/enable', [
                'secret' => $attackerSecret,
                'code' => $attackerCode,
            ])->assertStatus(422);

        // Sending valid code for server's pending secret succeeds and returns recovery codes
        $serverCode = $totp->generateCodeAt($serverSecret, (int) floor(time() / 30));
        $enableRes = $this->actingAs($user)
            ->postJson('/auth/2fa/enable', ['code' => $serverCode])
            ->assertOk()
            ->json();

        $this->assertCount(8, $enableRes['recovery_codes']);

        // Replay of the exact same TOTP code MUST be rejected
        $this->actingAs($user)
            ->postJson('/auth/2fa/verify', ['code' => $serverCode])
            ->assertStatus(422);

        // Recovery code works ONCE, second use MUST fail
        $recovery = $enableRes['recovery_codes'][0];
        $this->actingAs($user)
            ->postJson('/auth/2fa/verify', ['code' => $recovery])
            ->assertOk();
        $this->actingAs($user)
            ->postJson('/auth/2fa/verify', ['code' => $recovery])
            ->assertStatus(422);
    }
}

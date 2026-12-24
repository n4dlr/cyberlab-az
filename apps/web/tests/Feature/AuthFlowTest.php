<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_uses_argon2id_and_enforces_ethics_gate(): void
    {
        $response = $this->postJson('/auth/register', [
            'name' => 'Əli Məmmədov',
            'email' => 'ali@example.az',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $response->assertCreated()->assertJsonStructure(['user', 'token']);

        $user = User::where('email', 'ali@example.az')->firstOrFail();
        $this->assertStringStartsWith('$argon2id$', $user->password_hash);
        $this->assertSame(User::ROLE_STUDENT, $user->role);

        $token = $response->json('token');

        // Etik qaydalar qəbul edilmədən roadmap 403 qaytarır
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/roadmap')
            ->assertStatus(403)
            ->assertJsonPath('requires_ethics', true);

        // Etik qaydaları qəbul edirik
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/ethics/accept', ['accept' => true])
            ->assertOk();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/roadmap')
            ->assertOk();
    }

    public function test_register_validation_rejects_weak_password(): void
    {
        $this->postJson('/auth/register', [
            'name' => 'A',
            'email' => 'bad-email',
            'password' => '123',
            'password_confirmation' => '123',
        ])->assertStatus(422);
    }

    public function test_login_logout_and_password_reset_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.az',
            'password_hash' => Hash::make('OldPass1234!'),
        ]);

        // Yanlış parol -> 401
        $this->postJson('/auth/login', [
            'email' => 'student@example.az',
            'password' => 'WrongPass!',
        ])->assertStatus(401);

        // Doğru giriş
        $login = $this->postJson('/auth/login', [
            'email' => 'student@example.az',
            'password' => 'OldPass1234!',
        ])->assertOk();

        $token = $login->json('token');
        $this->assertNotEmpty($token);

        // Çıxış -> token ləğv olunur
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/auth/logout')
            ->assertOk();

        // Köhnə tokenlə giriş rədd olunur (yeni sorğuda sessiya sıfırlanmış vəziyyətdə)
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/roadmap')
            ->assertStatus(401);

        // Parol bərpası sorğusu (user enumeration yoxdur)
        $this->postJson('/auth/password/reset', ['email' => 'nonexistent@example.az'])
            ->assertOk();

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => 'student@example.az'],
            ['token' => Hash::make('reset-secret-token'), 'created_at' => now()]
        );

        $this->postJson('/auth/password/reset', [
            'email' => 'student@example.az',
            'token' => 'reset-secret-token',
            'password' => 'NewPass1234!',
            'password_confirmation' => 'NewPass1234!',
        ])->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass1234!', $user->password_hash));
    }

    public function test_admin_mandatory_2fa_and_rbac_enforcement(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.az',
            'password_hash' => Hash::make('AdminPass123!'),
        ]);

        // 2FA olmadan admin login etdikdə setup tələb olunur
        $login = $this->postJson('/auth/login', [
            'email' => 'admin@example.az',
            'password' => 'AdminPass123!',
        ])->assertOk()->assertJsonPath('requires_2fa_setup', true);

        $this->assertNull($login->json('token'));

        // 2FA aktivləşdirmədən admin endpointi 403 qaytarır
        $this->actingAs($admin)
            ->getJson('/admin/audit-logs')
            ->assertStatus(403)
            ->assertJsonPath('requires_2fa_setup', true);

        // 2FA aktivləşdiririk
        $enableInit = $this->actingAs($admin)->postJson('/auth/2fa/enable')->assertOk();
        $secret = $enableInit->json('secret');
        $code = app(TotpService::class)->generateCodeAt($secret, (int) floor(time() / 30));

        $enableConfirm = $this->actingAs($admin)->postJson('/auth/2fa/enable', [
            'secret' => $secret,
            'code' => $code,
        ])->assertOk();

        $adminToken = $enableConfirm->json('token');
        $this->assertNotEmpty($adminToken);

        // Artıq admin endpointi işləyir
        $this->withHeader('Authorization', 'Bearer '.$adminToken)
            ->getJson('/admin/audit-logs')
            ->assertOk();

        // Audit logda gizli açar yoxdur
        $this->assertDatabaseMissing('audit_logs', ['action' => 'auth.2fa_enabled', 'metadata' => $secret]);
        $this->assertTrue(AuditLog::where('action', 'auth.2fa_enabled')->exists());

        // Tələbə admin endpointinə girə bilməz (403)
        $student = User::factory()->create();
        $this->flushHeaders();
        $this->actingAs($student)
            ->withSession(['2fa_verified' => true])
            ->getJson('/admin/audit-logs')
            ->assertStatus(403);
    }

    public function test_auth_login_rate_limit_triggers_429(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/auth/login', [
                'email' => 'rate@example.az',
                'password' => 'WrongPass123!',
            ])->assertStatus(401);
        }

        $this->postJson('/auth/login', [
            'email' => 'rate@example.az',
            'password' => 'WrongPass123!',
        ])->assertStatus(429);
    }
}

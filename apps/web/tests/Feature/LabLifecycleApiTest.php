<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\LabInstance;
use App\Models\Lesson;
use App\Models\LessonPrerequisite;
use App\Models\Module;
use App\Models\Track;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LabLifecycleApiTest extends TestCase
{
    use RefreshDatabase;

    private function seedTwoLessonsWithLab(): array
    {
        $track = Track::factory()->create();
        $module = Module::factory()->create(['track_id' => $track->id, 'phase' => 2]);
        $l1 = Lesson::factory()->create(['module_id' => $module->id, 'code' => 'M01-L01', 'slug' => 'm01-l01']);
        $l2 = Lesson::factory()->create(['module_id' => $module->id, 'code' => 'M01-L02', 'slug' => 'm01-l02']);
        LessonPrerequisite::create(['lesson_id' => $l2->id, 'required_lesson_id' => $l1->id]);

        $lab1 = Lab::factory()->create(['lesson_id' => $l1->id, 'slug' => 'm01-l01-lab', 'image' => 'cyberlab/m01-linux:latest']);
        $lab2 = Lab::factory()->create(['lesson_id' => $l2->id, 'slug' => 'm01-l02-lab', 'image' => 'cyberlab/m01-linux:latest']);

        return [$lab1, $lab2];
    }

    public function test_lab_start_terminal_verify_extend_reset_stop_and_ownership(): void
    {
        [$lab1, $lab2] = $this->seedTwoLessonsWithLab();
        $student = User::factory()->create();
        $other = User::factory()->create();

        Http::fake([
            '*/v1/instances/start' => Http::response([
                'container_ref' => 'ctr_fake_1',
                'network_ref' => 'net_fake_1',
                'status' => 'running',
                'expires_at' => now()->addMinutes(60)->toIso8601String(),
            ], 200),
            '*/v1/instances/*/verify' => Http::response([
                'instance_id' => 1,
                'passed' => true,
                'exit_code' => 0,
                'stdout' => 'UĞUR',
                'stderr' => '',
            ], 200),
            '*/v1/instances/*/reset' => Http::response([
                'container_ref' => 'ctr_fake_2',
                'network_ref' => 'net_fake_2',
                'status' => 'running',
            ], 200),
            '*/v1/instances/*/stop' => Http::response(['status' => 'stopped'], 200),
            '*/v1/reap-orphans' => Http::response(['removed_containers' => [], 'removed_networks' => []], 200),
        ]);

        // Kilidli labı başlatmaq -> 403
        $this->actingAs($student)->postJson("/labs/{$lab2->id}/start")->assertStatus(403);

        // Lab UI (start-dan əvvəl)
        $this->actingAs($student)->get("/labs/{$lab1->id}")->assertOk()->assertSee('Labı Başlat');

        // Başlat
        $start = $this->actingAs($student)->postJson("/labs/{$lab1->id}/start")->assertCreated();
        $instanceId = $start->json('instance.id');

        // Lab UI (start-dan sonra)
        $this->actingAs($student)->get("/labs/{$lab1->id}")->assertOk()->assertSee('xterm-container');

        // Başqa istifadəçi terminal, extend, verify, stop edə bilməz -> 403
        $this->actingAs($other)->getJson("/lab-instances/{$instanceId}/terminal")->assertStatus(403);
        $this->actingAs($other)->postJson("/lab-instances/{$instanceId}/extend")->assertStatus(403);
        $this->actingAs($other)->postJson("/lab-instances/{$instanceId}/verify")->assertStatus(403);
        $this->actingAs($other)->postJson("/lab-instances/{$instanceId}/stop")->assertStatus(403);

        // Terminal bileti
        $term = $this->actingAs($student)->getJson("/lab-instances/{$instanceId}/terminal")->assertOk();
        $this->assertStringContainsString("/ws/lab-instances/{$instanceId}/terminal?token=", $term->json('ws_path'));

        // Verify
        $this->actingAs($student)->postJson("/lab-instances/{$instanceId}/verify")
            ->assertOk()
            ->assertJsonPath('passed', true);

        // Extend (1 dəfə icazəli, 2-ci dəfə 422)
        $this->actingAs($student)->postJson("/lab-instances/{$instanceId}/extend")->assertOk();
        $this->actingAs($student)->postJson("/lab-instances/{$instanceId}/extend")->assertStatus(422);

        // Reset
        $this->actingAs($student)->postJson("/lab-instances/{$instanceId}/reset")
            ->assertOk()
            ->assertJsonPath('instance.container_ref', 'ctr_fake_2');

        // Admin lab-instances siyahısı (tələbə 403, admin 200)
        $this->actingAs($student)->getJson('/admin/lab-instances')->assertStatus(403);
        $admin = User::factory()->admin()->create(['totp_secret' => app(TotpService::class)->generateSecret()]);
        $this->actingAs($admin)->withSession(['2fa_verified' => true])
            ->getJson('/admin/lab-instances')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Stop
        $this->actingAs($student)->postJson("/lab-instances/{$instanceId}/stop")
            ->assertOk()
            ->assertJsonPath('instance.status', 'stopped');

        // TTL reaper komandası vaxtı keçmiş instansiyanı expired edir
        $expired = LabInstance::factory()->create([
            'lab_id' => $lab1->id,
            'user_id' => $student->id,
            'status' => 'running',
            'expires_at' => now()->subMinutes(5),
        ]);
        $this->artisan('labs:reap')->assertExitCode(0);
        $this->assertSame('expired', $expired->fresh()->status);
    }
}

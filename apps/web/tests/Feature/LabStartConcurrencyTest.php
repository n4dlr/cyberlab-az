<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\LabInstance;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Progress;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabStartConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_start_reuses_starting_instance_and_blocks_exceeding_active_limit(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $track = Track::factory()->create();
        $module = Module::factory()->create(['track_id' => $track->id]);

        $lessons = [];
        $labs = [];
        for ($i = 1; $i <= 3; $i++) {
            $lesson = Lesson::factory()->create([
                'module_id' => $module->id,
                'code' => "M00-L0{$i}",
                'slug' => "concurrency-lesson-{$i}",
            ]);
            Progress::create([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'state' => 'in_progress',
            ]);
            $lessons[] = $lesson;
            $labs[] = Lab::factory()->create([
                'lesson_id' => $lesson->id,
                'slug' => "lab-concurrency-{$i}",
            ]);
        }

        // Simulate two in-flight 'starting' instances for the same user (default max is 2).
        $startingOne = LabInstance::create([
            'lab_id' => $labs[0]->id,
            'user_id' => $user->id,
            'status' => 'starting',
            'started_at' => now(),
            'expires_at' => now()->addMinutes(60),
        ]);
        LabInstance::create([
            'lab_id' => $labs[1]->id,
            'user_id' => $user->id,
            'status' => 'starting',
            'started_at' => now(),
            'expires_at' => now()->addMinutes(60),
        ]);

        // Re-requesting the first lab while it is 'starting' must reuse it instead of spawning a duplicate.
        $reuseResp = $this->actingAs($user)->postJson(route('labs.start', $labs[0]->id));
        $reuseResp->assertOk()
            ->assertJsonPath('reused', true)
            ->assertJsonPath('instance.id', $startingOne->id);

        // Requesting a third lab must be rejected with 422 while two are 'starting'.
        $limitResp = $this->actingAs($user)->postJson(route('labs.start', $labs[2]->id));
        $limitResp->assertStatus(422);
        $this->assertSame(2, LabInstance::where('user_id', $user->id)->count());
    }
}

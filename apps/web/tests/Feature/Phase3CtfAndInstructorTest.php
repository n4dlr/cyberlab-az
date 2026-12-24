<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Flag;
use App\Models\Submission;
use App\Models\User;
use App\Models\Writeup;
use App\Models\XpEvent;
use App\Services\ContentImportService;
use App\Services\FlagService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3CtfAndInstructorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(ContentImportService::class)->importFromDirectory();
    }

    private function verifiedStudent(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'ethics_accepted_at' => now(),
        ]);
    }

    public function test_ctf_catalog_and_dynamic_hmac_flag_lifecycle(): void
    {
        $student = $this->verifiedStudent();
        $challenge = Challenge::where('slug', 'ctf-m10-l01')->firstOrFail();

        $this->actingAs($student)
            ->getJson('/challenges')
            ->assertOk()
            ->assertJsonStructure(['challenges', 'total_xp', 'solved_count']);

        // View challenge page -> issues HMAC flag (plaintext never stored)
        $this->actingAs($student)
            ->get("/challenges/{$challenge->slug}")
            ->assertOk()
            ->assertSee('Flag Göndər');

        $flagService = app(FlagService::class);
        $plainFlag = $flagService->derivePlaintextFlag($challenge, $student);

        $flagRow = Flag::where('challenge_id', $challenge->id)->where('user_id', $student->id)->firstOrFail();
        $this->assertNotEquals($plainFlag, $flagRow->flag_hmac);
        $this->assertEquals(64, strlen($flagRow->flag_hmac));

        // Unlock hint #1 (cost 10)
        $hint = $challenge->hints()->firstOrFail();
        $this->actingAs($student)
            ->postJson("/hints/{$hint->id}/unlock")
            ->assertOk()
            ->assertJsonPath('cost', $hint->cost);

        // Wrong flag rejected
        $this->actingAs($student)
            ->postJson("/challenges/{$challenge->id}/submit", ['flag' => 'CYBERLAB{wrong_flag}'])
            ->assertStatus(422)
            ->assertJsonPath('is_correct', false);

        // Writeup forbidden before solve
        $this->actingAs($student)
            ->postJson("/challenges/{$challenge->id}/writeups", ['body' => str_repeat('Bu test writeup mətnidir. ', 3)])
            ->assertStatus(403);

        // Correct flag accepted, XP awarded minus hint cost, badge awarded
        $expectedXp = max(10, $challenge->points - $hint->cost);
        $this->actingAs($student)
            ->postJson("/challenges/{$challenge->id}/submit", ['flag' => $plainFlag])
            ->assertOk()
            ->assertJsonPath('is_correct', true)
            ->assertJsonPath('xp_awarded', $expectedXp);

        // Duplicate submit gives 0 extra XP
        $this->actingAs($student)
            ->postJson("/challenges/{$challenge->id}/submit", ['flag' => $plainFlag])
            ->assertOk()
            ->assertJsonPath('already_solved', true)
            ->assertJsonPath('xp_awarded', 0);

        $this->assertEquals($expectedXp, XpEvent::where('user_id', $student->id)->sum('points'));

        // Plaintext flag must NEVER appear in submissions table
        $sub = Submission::where('user_id', $student->id)->where('is_correct', true)->firstOrFail();
        $this->assertNotEquals($plainFlag, $sub->submitted_hash);

        // Leaderboard includes student
        $this->actingAs($student)
            ->getJson('/leaderboard')
            ->assertOk()
            ->assertJsonFragment(['user_id' => $student->id, 'total_xp' => $expectedXp, 'solves' => 1]);

        // Writeup allowed after solve
        $this->actingAs($student)
            ->postJson("/challenges/{$challenge->id}/writeups", ['body' => str_repeat('Mən jq ilə alerts.json faylını analiz etdim. ', 2)])
            ->assertStatus(201);
        $this->assertEquals(1, Writeup::where('author_id', $student->id)->count());
    }

    public function test_instructor_panel_rbac_and_writeup_review(): void
    {
        $student = $this->verifiedStudent();
        $instructor = User::factory()->create([
            'role' => User::ROLE_INSTRUCTOR,
            'ethics_accepted_at' => now(),
        ]);

        $challenge = Challenge::where('slug', 'ctf-m10-l01')->firstOrFail();
        $writeup = Writeup::create([
            'challenge_id' => $challenge->id,
            'author_id' => $student->id,
            'body' => str_repeat('Ətraflı SOC triage writeup nümunəsi. ', 3),
            'status' => 'pending',
        ]);

        // Student forbidden
        $this->actingAs($student)->get('/instructor')->assertStatus(403);

        // Instructor allowed and can approve writeup
        $this->actingAs($instructor)
            ->get('/instructor')
            ->assertOk()
            ->assertSee('Müəllim Paneli');

        $this->actingAs($instructor)
            ->post("/instructor/writeups/{$writeup->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $this->assertEquals('approved', $writeup->fresh()->status);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Report;
use App\Models\User;
use App\Services\ContentImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4ReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(ContentImportService::class)->importFromDirectory();
    }

    public function test_student_can_submit_report_and_instructor_can_grade(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT, 'ethics_accepted_at' => now()]);
        $instructor = User::factory()->create(['role' => User::ROLE_INSTRUCTOR, 'ethics_accepted_at' => now()]);
        $challenge = Challenge::where('slug', 'ctf-m23-l08')->firstOrFail();

        $body = "## Executive Summary\nİcazəli lab pentestində kritik tapıntı aşkarlandı və remediation verildi.\n## Remediation\nParametrli sorğudan istifadə edin.";

        // Student submits report
        $res = $this->actingAs($student)
            ->postJson('/reports', [
                'challenge_id' => $challenge->id,
                'body_md' => $body,
            ])
            ->assertStatus(201);

        $reportId = $res->json('report.id');
        $this->assertNotNull($reportId);

        // Student sees report on /reports
        $this->actingAs($student)
            ->get('/reports')
            ->assertOk()
            ->assertSee('Executive Summary');

        // Student cannot grade their own report
        $this->actingAs($student)
            ->postJson("/instructor/reports/{$reportId}/grade", ['score' => 100])
            ->assertStatus(403);

        // Instructor grades report
        $this->actingAs($instructor)
            ->postJson("/instructor/reports/{$reportId}/grade", ['score' => 95])
            ->assertOk()
            ->assertJsonPath('report.score', 95);

        $this->assertEquals(95, Report::findOrFail($reportId)->score);
        $this->assertEquals($instructor->id, Report::findOrFail($reportId)->reviewer_id);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5TeamsAndEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_create_and_join_flow_with_events(): void
    {
        $owner = User::factory()->create(['ethics_accepted_at' => now()]);
        $member = User::factory()->create(['ethics_accepted_at' => now()]);

        Event::create([
            'title' => 'CyberLab AZ Qış CTF 2026',
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDay(),
            'scoring_mode' => 'dynamic',
            'freeze_at' => now()->addHours(20),
        ]);

        // Owner creates team
        $createRes = $this->actingAs($owner)
            ->postJson('/teams', ['name' => 'Baku Purple Squad'])
            ->assertStatus(201);

        $inviteCode = $createRes->json('invite_code');
        $this->assertNotEmpty($inviteCode);

        // Wrong invite code fails
        $this->actingAs($member)
            ->postJson('/teams/join', ['invite_code' => 'WRONG12345'])
            ->assertStatus(422);

        // Correct invite code joins team
        $this->actingAs($member)
            ->postJson('/teams/join', ['invite_code' => $inviteCode])
            ->assertOk()
            ->assertJsonPath('team.name', 'Baku Purple Squad');

        // Teams page lists team and event
        $this->actingAs($member)
            ->get('/teams')
            ->assertOk()
            ->assertSee('Baku Purple Squad')
            ->assertSee('CyberLab AZ Qış CTF 2026');
    }
}

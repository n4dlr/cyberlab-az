<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\ReviewCard;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningAndContentApiTest extends TestCase
{
    use RefreshDatabase;

    private function createVerifiedAdmin(): User
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();

        return User::factory()->admin()->create([
            'totp_secret' => $secret,
        ]);
    }

    public function test_admin_can_import_m00_content_and_student_follows_learning_flow(): void
    {
        $admin = $this->createVerifiedAdmin();

        // İcazəsiz istifadəçi import edə bilməz
        $student = User::factory()->create();
        $this->actingAs($student)
            ->withSession(['2fa_verified' => true])
            ->postJson('/admin/content/import')
            ->assertStatus(403);

        // Admin məzmunu import edir
        $this->actingAs($admin)
            ->withSession(['2fa_verified' => true])
            ->postJson('/admin/content/import')
            ->assertOk()
            ->assertJsonPath('stats.lessons', 91);

        // Roadmap: M00-L01 açıq, M00-L02 kilidli olmalıdır
        $roadmap = $this->actingAs($student)
            ->withSession(['2fa_verified' => true])
            ->getJson('/roadmap')
            ->assertOk();

        $lessons = collect($roadmap->json('tracks.0.modules.0.lessons'));
        $l1 = $lessons->firstWhere('code', 'M00-L01');
        $l2 = $lessons->firstWhere('code', 'M00-L02');

        $this->assertTrue($l1['unlocked']);
        $this->assertFalse($l2['unlocked']);

        // Kilidli dərs 403 qaytarır
        $this->actingAs($student)
            ->getJson('/lessons/'.$l2['slug'])
            ->assertStatus(403);

        // M00-L01 dərsini oxuyuruq
        $lessonResp = $this->actingAs($student)
            ->getJson('/lessons/'.$l1['slug'])
            ->assertOk()
            ->assertJsonPath('lesson.code', 'M00-L01');

        $firstSectionId = $lessonResp->json('sections.0.id');

        // Qeyd saxlama
        $this->actingAs($student)
            ->putJson('/lessons/'.$l1['slug'].'/note', [
                'body' => 'CPU Fetch-Decode-Execute dövrü vacibdir.',
            ])
            ->assertOk();

        // Mənfi: başqa dərsə aid bölmə ID ilə proqres yazmaq 422 verməlidir
        $this->actingAs($student)
            ->postJson('/lessons/'.$l1['slug'].'/progress', [
                'state' => 'completed',
                'last_section_id' => 999999,
            ])
            ->assertStatus(422);

        // Düzgün proqres tamamlama -> M00-L02 açılır
        $this->actingAs($student)
            ->postJson('/lessons/'.$l1['slug'].'/progress', [
                'state' => 'completed',
                'last_section_id' => $firstSectionId,
            ])
            ->assertOk();

        $this->actingAs($student)
            ->getJson('/lessons/'.$l2['slug'])
            ->assertOk();

        // Axtarış: müsbət və mənfi
        $this->actingAs($student)
            ->getJson('/search?q=CPU')
            ->assertOk()
            ->assertJsonFragment(['code' => 'M00-L01']);

        $this->actingAs($student)
            ->getJson('/search?q=')
            ->assertStatus(422);

        // Test göndərmə və Aralıqlı Təkrar (Spaced Repetition)
        $lesson1Model = Lesson::where('code', 'M00-L01')->firstOrFail();
        $quiz = Quiz::with('questions.answers')->where('lesson_id', $lesson1Model->id)->firstOrFail();
        $answersPayload = [];
        foreach ($quiz->questions as $q) {
            $answersPayload[$q->id] = $q->answers->firstWhere('is_correct', true)->id;
        }

        $this->actingAs($student)
            ->postJson('/quizzes/'.$quiz->id.'/attempts', ['answers' => $answersPayload])
            ->assertCreated()
            ->assertJsonPath('passed', true)
            ->assertJsonPath('score', 100);

        // Review kartları yarandı; başqa istifadəçinin kartına cavab vermək 403 verməlidir
        $otherUser = User::factory()->create();
        ReviewCard::where('user_id', $student->id)->update(['due_at' => now()->subMinute()]);
        $card = ReviewCard::where('user_id', $student->id)->firstOrFail();

        $this->actingAs($student)
            ->getJson('/review/due')
            ->assertOk()
            ->assertJsonCount(8, 'cards');

        $this->actingAs($otherUser)
            ->postJson('/review/'.$card->id.'/answer', [
                'answer_ids' => [$quiz->questions->first()->answers->first()->id],
            ])
            ->assertStatus(403);

        $correctAnsId = $card->question->answers->firstWhere('is_correct', true)->id;
        $this->actingAs($student)
            ->postJson('/review/'.$card->id.'/answer', ['answer_ids' => [$correctAnsId]])
            ->assertOk()
            ->assertJsonPath('is_correct', true);
    }

    public function test_security_headers_and_openapi_endpoint(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy');

        $this->getJson('/api/openapi.json')
            ->assertOk()
            ->assertJsonPath('openapi', '3.1.0');
    }
}

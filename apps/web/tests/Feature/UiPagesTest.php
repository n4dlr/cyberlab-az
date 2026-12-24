<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_authenticated_phase1_pages_render_and_escape_xss(): void
    {
        $this->get('/')->assertOk()->assertSee('CyberLab AZ');
        $this->get('/login')->assertOk()->assertSee('Hesaba giriş');
        $this->get('/register')->assertOk()->assertSee('Yeni hesab');
        $this->get('/password/reset')->assertOk()->assertSee('Parol bərpası');

        $admin = User::factory()->admin()->create([
            'totp_secret' => app(TotpService::class)->generateSecret(),
        ]);

        $this->actingAs($admin)
            ->withSession(['2fa_verified' => true])
            ->post('/admin/content/import')
            ->assertRedirect();

        $this->actingAs($admin)
            ->withSession(['2fa_verified' => true])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Admin Paneli');

        $student = User::factory()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Növbəti tövsiyə olunan dərs');

        $this->actingAs($student)
            ->get('/placement-test')
            ->assertOk()
            ->assertSee('İlkin səviyyə testi');

        $this->actingAs($student)
            ->post('/placement-test', [
                'answers' => ['q1' => 'a', 'q2' => 'b', 'q3' => 'b'],
            ])
            ->assertRedirect(route('roadmap'));

        $this->actingAs($student)->get('/roadmap')->assertOk()->assertSee('M00-L01');
        $this->actingAs($student)->get('/glossary')->assertOk()->assertSee('Mərkəzi Prosessor');
        $this->actingAs($student)->get('/cheatsheets')->assertOk()->assertSee('lscpu');
        $this->actingAs($student)->get('/review')->assertOk()->assertSee('Aralıqlı Təkrar');
        $this->actingAs($student)->get('/profile')->assertOk()->assertSee($student->email);

        $lesson = Lesson::where('code', 'M00-L01')->firstOrFail();
        $this->actingAs($student)
            ->post('/lessons/'.$lesson->slug.'/note', [
                'body' => '<script>alert("xss")</script>Qeydim',
            ])
            ->assertRedirect();

        $this->actingAs($student)
            ->get('/lessons/'.$lesson->slug)
            ->assertOk()
            ->assertSee('Qeydim')
            ->assertDontSee('<script>alert("xss")</script>', false);

        $quiz = Quiz::where('lesson_id', $lesson->id)->firstOrFail();
        $this->actingAs($student)->get('/quizzes/'.$quiz->id)->assertOk()->assertSee('Test (Quiz)');

        $this->actingAs($student)
            ->post('/profile/preferences', ['theme' => 'light', 'name' => 'Test Tələbə'])
            ->assertRedirect();

        $student->refresh();
        $this->assertSame('light', $student->theme);

        // 403 & 404 səhifələri
        $this->actingAs($student)->get('/admin')->assertStatus(403)->assertSee('403');
        $this->actingAs($student)->get('/bu-sehife-yoxdur')->assertStatus(404)->assertSee('404');
    }
}

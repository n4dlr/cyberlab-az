<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_hmac_verified_certificate(): void
    {
        $user = User::factory()->create([
            'name' => 'Sertifikat Tələbə',
            'ethics_accepted_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/certificate')
            ->assertOk()
            ->assertSee('Uğur Sertifikatı')
            ->assertSee('Sertifikat Tələbə')
            ->assertSee('Təsdiq kodu (HMAC)');
    }
}

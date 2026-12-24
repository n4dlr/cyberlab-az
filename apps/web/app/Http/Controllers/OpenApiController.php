<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class OpenApiController extends Controller
{
    public function spec(): JsonResponse
    {
        return response()->json([
            'openapi' => '3.1.0',
            'info' => [
                'title' => 'CyberLab AZ API',
                'version' => '0.2.0-phase2',
                'description' => 'Kibertəhlükəsizlik Öyrənmə və CTF Platforması OpenAPI spesifikasiyası (PHASE 1 + PHASE 2).',
            ],
            'paths' => [
                '/auth/register' => ['post' => ['summary' => 'İstifadəçi qeydiyyatı (student)', 'responses' => ['201' => ['description' => 'Yaradıldı'], '422' => ['description' => 'Validasiya xətası'], '429' => ['description' => 'Rate limit']]]],
                '/auth/login' => ['post' => ['summary' => 'Giriş (Argon2id + 2FA yoxlaması)', 'responses' => ['200' => ['description' => 'Uğurlu'], '401' => ['description' => 'Yanlış məlumat'], '429' => ['description' => 'Rate limit']]]],
                '/auth/logout' => ['post' => ['summary' => 'Çıxış və sessiyanın ləğvi', 'responses' => ['200' => ['description' => 'Uğurlu'], '401' => ['description' => 'İcazəsiz']]]],
                '/auth/password/reset' => ['post' => ['summary' => 'Parol bərpası sorğusu və təsdiqi', 'responses' => ['200' => ['description' => 'Qəbul edildi'], '422' => ['description' => 'Yanlış token']]]],
                '/auth/2fa/enable' => ['post' => ['summary' => 'TOTP 2FA aktivləşdirmə', 'responses' => ['200' => ['description' => 'Aktivləşdirildi'], '401' => ['description' => 'İcazəsiz']]]],
                '/auth/2fa/verify' => ['post' => ['summary' => 'TOTP 2FA kod yoxlaması', 'responses' => ['200' => ['description' => 'Təsdiqləndi'], '422' => ['description' => 'Yanlış kod']]]],
                '/roadmap' => ['get' => ['summary' => 'Roadmap və ilkin tələb kilidləri', 'responses' => ['200' => ['description' => 'Uğurlu'], '401' => ['description' => 'İcazəsiz']]]],
                '/lessons/{id}' => ['get' => ['summary' => 'Dərs məzmunu və bölmələr', 'responses' => ['200' => ['description' => 'Uğurlu'], '403' => ['description' => 'Kilidli'], '404' => ['description' => 'Tapılmadı']]]],
                '/lessons/{id}/progress' => ['post' => ['summary' => 'Dərs proqresini yeniləmə', 'responses' => ['200' => ['description' => 'Yeniləndi'], '403' => ['description' => 'Kilidli'], '422' => ['description' => 'Validasiya xətası']]]],
                '/lessons/{id}/note' => ['put' => ['summary' => 'Şəxsi dərs qeydini saxlama', 'responses' => ['200' => ['description' => 'Saxlanıldı'], '401' => ['description' => 'İcazəsiz']]]],
                '/search' => ['get' => ['summary' => 'Dərs və lüğət terminləri axtarışı', 'responses' => ['200' => ['description' => 'Nəticələr'], '422' => ['description' => 'Boş sorğu']]]],
                '/quizzes/{id}/attempts' => ['post' => ['summary' => 'Test cəhdi göndərmə və izahlar', 'responses' => ['201' => ['description' => 'Qiymətləndirildi'], '403' => ['description' => 'Kilidli'], '422' => ['description' => 'Limit və ya validasiya']]]],
                '/review/due' => ['get' => ['summary' => 'Vaxtı çatmış təkrar kartları', 'responses' => ['200' => ['description' => 'Kart siyahısı']]]],
                '/review/{card}/answer' => ['post' => ['summary' => 'Təkrar kartına cavab (sahiblik yoxlanılır)', 'responses' => ['200' => ['description' => 'Yeniləndi'], '403' => ['description' => 'Başqasının kartı']]]],
                '/labs/{id}/start' => ['post' => ['summary' => 'İzolyasiyalı lab başlatma', 'responses' => ['201' => ['description' => 'Başladıldı'], '403' => ['description' => 'Kilidli'], '422' => ['description' => 'Aktiv lab limiti']]]],
                '/lab-instances/{id}/stop' => ['post' => ['summary' => 'Lab instansiyasını dayandırma', 'responses' => ['200' => ['description' => 'Dayandırıldı'], '403' => ['description' => 'İcazəsiz']]]],
                '/lab-instances/{id}/reset' => ['post' => ['summary' => 'Lab instansiyasını sıfırlama', 'responses' => ['200' => ['description' => 'Sıfırlandı'], '403' => ['description' => 'İcazəsiz']]]],
                '/lab-instances/{id}/extend' => ['post' => ['summary' => 'Lab TTL müddətini birdəfəlik uzatma (+30 dəq)', 'responses' => ['200' => ['description' => 'Uzadıldı'], '422' => ['description' => 'Artıq uzadılıb']]]],
                '/lab-instances/{id}/terminal' => ['get' => ['summary' => 'WebSocket terminal bileti və URL', 'responses' => ['200' => ['description' => 'Bilet verildi'], '403' => ['description' => 'İcazəsiz']]]],
                '/lab-instances/{id}/verify' => ['post' => ['summary' => 'Avtomatik lab yoxlaması (verify.py)', 'responses' => ['200' => ['description' => 'Yoxlama nəticəsi'], '403' => ['description' => 'İcazəsiz']]]],
                '/admin/content/import' => ['post' => ['summary' => 'Məzmun importu (Admin + 2FA)', 'responses' => ['200' => ['description' => 'İmport edildi'], '403' => ['description' => 'Admin icazəsi yoxdur']]]],
                '/admin/lab-instances' => ['get' => ['summary' => 'Aktiv və son lab instansiyaları (Admin + 2FA)', 'responses' => ['200' => ['description' => 'Siyahı'], '403' => ['description' => 'Admin icazəsi yoxdur']]]],
                '/admin/audit-logs' => ['get' => ['summary' => 'Audit jurnalı (Admin + 2FA)', 'responses' => ['200' => ['description' => 'Audit jurnalı'], '403' => ['description' => 'Admin icazəsi yoxdur']]]],
            ],
        ]);
    }
}

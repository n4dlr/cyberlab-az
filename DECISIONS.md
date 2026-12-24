# Memarlıq və Texniki Qərarlar (`DECISIONS.md`)

Bu sənəd platformanın qurulması zamanı verilən əsas arxitektura, təhlükəsizlik və texnologiya qərarlarını qeyd edir.

---

## ADR-001: Texnologiya Yığını və Versiyalar (2026-12-24)
- **Web Backend:** Laravel 13 (PHP 8.3+), PostgreSQL, Redis 8, Laravel Queue Worker və Laravel Scheduler.
- **Frontend:** Blade + Alpine.js/Tailwind CSS (CDN asılılığı olmadan Vite ilə lokal bundle edilir), responsiv (360px mobil + desktop), qaranlıq (Dark) və açıq (Light) tema, Azərbaycan dili + mötərizədə ingilis texniki terminləri.
- **Orchestrator:** Python 3.12 + FastAPI (`apps/orchestrator/`). Docker və VM/lab runtime ilə yalnız bu servis danışır.
- **Reverse Proxy:** Nginx (TLS/HTTP başlıqları, CSP, rate-limit, WebSocket proxy; ilkin olaraq yalnız `127.0.0.1` üzərində bind edilir).

## ADR-002: `sessions` Cədvəli və Laravel Sessiya İdarəsi
- Laravel HTTP veb sessiyası və keş/rate-limiter üçün **Redis 8** istifadə olunur (`SESSION_DRIVER=redis`, `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`).
- Verilənlər bazasındakı `sessions` cədvəli (`id`, `user_id`, `token_hash`, `ip`, `user_agent`, `expires_at`, `created_at`, `updated_at`) aktiv autentifikasiya olunmuş token/cihaz sessiyalarını izləmək, ləğv etmək (logout/revoke) və audit üçün saxlanılır.

## ADR-003: Parol Hashing, 2FA və Etik Qaydalar
- Parollar `PASSWORD_ARGON2ID` (`Argon2id`) ilə hash olunur.
- TOTP 2FA (`RFC 6238`, 6 rəqəmli, 30 saniyəlik pəncərə) PHP-də standart HMAC-SHA1/Base32 ilə kənar xarici şəbəkə asılılığı olmadan tətbiq edilir; `totp_secret` verilənlər bazasında Laravel-in `encrypted` cast-ı ilə şifrələnmiş saxlanılır.
- `admin` rolu üçün 2FA məcburidir (`EnsureAdminTwoFactor` middleware).
- İlk girişdə bütün istifadəçilər etik davranış qaydalarını (`ethics_accepted_at`) qəbul etməlidirlər.

## ADR-004: Lab İzolyasiyası və M00 Docker/QEMU Strategiyası
- Bölmə 6-ya əsasən bütün lab konteynerləri `cap_drop: ALL`, `no-new-privileges: true`, `seccomp`, CPU/RAM/PID limitləri və `internal: true` şəbəkəsi ilə yaradılır; `privileged`, `host` network/PID və `docker.sock` qadağandır.
- İstifadəçinin `davam et, docker` qərarına uyğun olaraq M00 (`M00-L01..M00-L04`) labları PHASE 1-də izolyasiyalı Docker baza obrazları (`labs/base-images/m00-base/`) və QEMU istifadəçi/headless simulyasiyaları üzərində qurulur; hər dərsin `verify.py` skripti Docker konteynerində pozitiv (istinad həll) və neqativ (boş həll) sınaqlarla təsdiqlənir. Tam brauzer içi dinamik Orchestrator / `xterm.js` inteqrasiyası PHASE 2-də qoşulur.
- `no-new-privileges` ilə ziddiyyət təşkil edən SUID/privesc və kernel/firewall dəyişikliyi labları gələcək phase-lərdə host nüvəsini riskə atmamaq üçün izolyasiyalı QEMU/KVM mikroVM-lərə yönləndiriləcək.

## ADR-005: Məzmun Formatı və İdxal (`content/<lesson-id>/`)
- Hər dərs qovluğunda `lesson.md` (YAML frontmatter + bölmələr), `quiz.yaml` (8-10 sual + cavab izahları), `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md` yerləşir.
- İdxal idempotentdir (`POST /admin/content/import` və `php artisan content:import`): dərs versiyası, alt bölmələr, ilkin tələblər, testlər, suallar, cavablar, lüğət terminləri, lab və challenge qeydləri bazaya sinxronlaşdırılır.

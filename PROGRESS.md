# CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması İcra Planı və İzləmə (`PROGRESS.md`)

> **Status:** Bütün 5 PHASE Tamamlandı (Yoxlanıldı)  
> **Başlama tarixi:** 2026-12-24  
> **Qayda:** Yalnız 5 PHASE; hər phase-in qəbul meyarları keçmədən növbətisinə keçilmir. Hər dərs, API, cədvəl, səhifə və təhlükəsizlik tələbi yoxlanıldıqdan sonra `[x]` kimi işarələnir.

---

## 0. Qovluq Strukturu və Ümumi Tələblər

- [x] `apps/web/` (Laravel 13, PHP 8.3+, PostgreSQL, Redis, Queue Worker, Scheduler, Blade + Tailwind CSS, Light/Dark tema, AZ interfeys + EN terminlər)
- [x] `apps/orchestrator/` (Python 3.12, FastAPI, `docker-socket-proxy` üzərindən tam Docker lifecycle: network/container, TTL/reaper, reset, verify, HMAC WebSocket terminal)
- [x] `content/<lesson-id>/` (`lesson.md`, `quiz.yaml`, `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md` — M00 + M01–M05 + M10–M14 + M20–M23 + M30 = 91 dərs)
- [x] `labs/base-images/` (`m00-base`, `m01-linux`, `m02-network`, `m03-windows-sim`, `m04-dev`, `m05-security`, `m10-blueteam`, `m20-redteam` qeyri-root `student` obrazları)
- [x] `infra/compose/` (`php.ini`)
- [x] `infra/nginx/` (`Dockerfile`, `default.conf` — CSP, security headers, 127.0.0.1 bind)
- [x] `infra/backup/` (`backup.sh`, `restore.sh` — SHA-256 yoxlamalı PostgreSQL backup/restore)
- [x] `tests/e2e/` (`test_phase1_e2e.py` .. `test_phase5_e2e.py` — Playwright 360px mobil + desktop E2E)
- [x] `tests/security/` (`test_phase1_security.py`, `test_phase2_labs.py` .. `test_phase5_labs.py` — Bölmə 6 və bütün 91 labın izolyasiya testləri)
- [x] `docs/` (`docs/threat-model.md`)
- [x] `Makefile`
- [x] `docker-compose.yml` & `.env.example` (`cp .env.example .env && docker compose up -d`)
- [x] `PROGRESS.md`
- [x] `DECISIONS.md`
- [x] `README.md` (PHASE 5 yekun vəziyyəti üzrə yeniləndi)

---

## 1. Verilənlər Bazası Cədvəlləri (34 Cədvəl — Migration, Model, Factory, Əlaqə Testi)

- [x] `users`
- [x] `sessions`
- [x] `tracks`
- [x] `modules`
- [x] `lessons`
- [x] `lesson_prerequisites`
- [x] `lesson_sections`
- [x] `glossary_terms`
- [x] `quizzes`
- [x] `questions`
- [x] `answers`
- [x] `quiz_attempts`
- [x] `progress`
- [x] `notes`
- [x] `bookmarks`
- [x] `review_cards`
- [x] `labs`
- [x] `lab_instances`
- [x] `lab_events`
- [x] `challenges`
- [x] `flags`
- [x] `submissions`
- [x] `hints`
- [x] `hint_unlocks`
- [x] `writeups`
- [x] `xp_events`
- [x] `badges`
- [x] `user_badges`
- [x] `teams`
- [x] `team_members`
- [x] `events`
- [x] `event_challenges`
- [x] `reports`
- [x] `audit_logs`

---

## 2. API Endpointləri (30 Endpoint)

### PHASE 1-də Aktivləşdirilmiş və Test Edilmiş (16 Endpoint)
- [x] `POST /auth/register`
- [x] `POST /auth/login`
- [x] `POST /auth/logout`
- [x] `POST /auth/password/reset`
- [x] `POST /auth/2fa/enable`
- [x] `POST /auth/2fa/verify`
- [x] `GET /roadmap`
- [x] `GET /lessons/{id}`
- [x] `POST /lessons/{id}/progress`
- [x] `PUT /lessons/{id}/note`
- [x] `GET /search`
- [x] `POST /quizzes/{id}/attempts`
- [x] `GET /review/due`
- [x] `POST /review/{card}/answer`
- [x] `POST /admin/content/import`
- [x] `GET /admin/audit-logs`

### PHASE 2-də Aktivləşdirilmiş və Test Edilmiş (7 Endpoint)
- [x] `POST /labs/{id}/start` (PHASE 2)
- [x] `POST /lab-instances/{id}/stop` (PHASE 2)
- [x] `POST /lab-instances/{id}/reset` (PHASE 2)
- [x] `POST /lab-instances/{id}/extend` (PHASE 2)
- [x] `GET /lab-instances/{id}/terminal` (PHASE 2)
- [x] `POST /lab-instances/{id}/verify` (PHASE 2)
- [x] `GET /admin/lab-instances` (PHASE 2)

### PHASE 3-də Aktivləşdirilmiş və Test Edilmiş (4 Endpoint + Writeup/Instructor)
- [x] `GET /challenges` (PHASE 3)
- [x] `POST /challenges/{id}/submit` (PHASE 3)
- [x] `POST /hints/{id}/unlock` (PHASE 3)
- [x] `GET /leaderboard` (PHASE 3)

### PHASE 4-də Aktivləşdirilmiş və Test Edilmiş
- [x] `POST /reports` (PHASE 4)

### PHASE 5-də Aktivləşdirilmiş və Test Edilmiş
- [x] `POST /teams` (PHASE 5)
- [x] `POST /teams/join` (PHASE 5)

---

## 3. Səhifələr və UX (20 Səhifə)

### PHASE 1-də Hazır olanlar (13 Səhifə/Qrup)
- [x] Ana səhifə (`/`)
- [x] Qeydiyyat və giriş (`/login`, `/register`, `/password/reset`, `/2fa/setup`, `/2fa/verify`, `/ethics`)
- [x] İlkin səviyyə testi (`/placement-test`)
- [x] Şəxsi panel (`/dashboard`)
- [x] Roadmap (`/roadmap`)
- [x] Dərs oxuyucu (`/lessons/{slug}`)
- [x] Test (`/quizzes/{id}`)
- [x] Təkrar (`/review`)
- [x] Lüğət (`/glossary`)
- [x] Cheat sheet kitabxanası (`/cheatsheets`)
- [x] Profil və nişanlar (`/profile`)
- [x] Admin paneli (`/admin`)
- [x] Xəta səhifələri (`403`, `404`, `429`, `500`, `503`)

- [x] Lab ekranı — təlimat və `xterm.js` WebSocket terminalı yan-yana (`/labs/{id}`) (PHASE 2; `noVNC` placeholder kimi saxlanılıb)

### PHASE 3-də Hazır olanlar
- [x] CTF kataloqu (`/challenges`) (PHASE 3)
- [x] Challenge (`/challenges/{slug}`) (PHASE 3)
- [x] Leaderboard (`/leaderboard`) (PHASE 3)
- [x] Müəllim paneli (`/instructor`) (PHASE 3)

### PHASE 4-də Hazır olanlar
- [x] Hesabat redaktoru (`/reports`) (PHASE 4)

### PHASE 5-də Hazır olanlar
- [x] Komanda və CTF yarışları (`/teams`) (PHASE 5)

---

## 4. Məcburi Təhlükəsizlik Tələbləri (Bölmə 6)

- [x] Hər lab instansiyası izolyasiyalı şəbəkədə (`--network none` / `isolated_internal`, internet və DB əlçatmaz) — PHASE 1 testlə sübut edilib
- [x] `privileged`, `host` network/PID və `docker.sock` qadağan — Compose testi ilə sübut edilib
- [x] `cap_drop: ALL`, `no-new-privileges: true`, CPU/RAM/PID limiti — M00 Docker testində sübut edilib
- [x] Orchestrator allowlist validation (`/v1/allowlist/validate`) — Orchestrator testində sübut edilib
- [x] Argon2id, CSRF, CSP, təhlükəsiz cookie, rate limit, admin üçün məcburi 2FA — Feature testlə sübut edilib
- [x] İlk girişdə etik qaydalar qəbulu — Feature və E2E testlə sübut edilib
- [x] Platforma ilkin olaraq yalnız `127.0.0.1` üzərində işləyir — Compose testi ilə sübut edilib
- [x] Dinamik TTL reaper və orphan cleanup (`labs:reap` scheduler + `/v1/reap-orphans`) — PHASE 2-də tamamlandı
- [x] Per-user HMAC Flag endpointləri (`FlagService` + `CtfController`) — PHASE 3-də tamamlandı

---

## 5. Phase-lər üzrə İcra Planı

### PHASE 1: Skelet, Auth, Dərs Mühərriki (M00: 4 dərs) — TAMAMLANDI
- [x] Compose skeleti, Nginx, PostgreSQL, Redis, Queue Worker, Scheduler, Laravel 13, FastAPI Orchestrator, CI (`.github/workflows/ci.yml`)
- [x] 34 DB cədvəli üzrə migrasiyalar, modellər, factory-lər və əlaqə testləri (`DatabaseRelationsTest`)
- [x] Auth, RBAC (`student`, `instructor`, `admin`), Argon2id, sessiya idarəsi, parol bərpası, TOTP 2FA (admin üçün məcburi), etik qaydalar qəbulu
- [x] Məzmun importu (`POST /admin/content/import` + `content:import`), Roadmap, Dərs oxuyucu, Qeydlər, Əlfəcinlər, Axtarış, Lüğət, Cheat sheet kitabxanası
- [x] Test (Quiz) mühərriki, İlkin səviyyə testi, Proqres izləmə, Aralıqlı Təkrar (Spaced Repetition)
- [x] Frontend (Light/Dark tema, 360px mobil + desktop, klaviatura/a11y)
- [x] `M00-L01`: Kompüter necə işləyir (`lesson.md`, `quiz.yaml`, `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md`)
- [x] `M00-L02`: Say sistemləri və kodlaşdırma (`lesson.md`, `quiz.yaml`, `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md`)
- [x] `M00-L03`: Boot prosesi və firmware (`lesson.md`, `quiz.yaml`, `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md`)
- [x] `M00-L04`: Virtualizasiya (`lesson.md`, `quiz.yaml`, `cheatsheet.md`, `lab.yaml`, `verify.py`, `solution.md`)
- [x] Unit, Feature, E2E və Bölmə 6 təhlükəsizlik testləri; `docker compose up -d` uğurlu; `README.md` yeniləndi

### PHASE 2: Orchestrator və Baza Kursları (M01–M05: 31 dərs) — TAMAMLANDI
- [x] FastAPI Orchestrator: `docker-socket-proxy` (`PRIVILEGED: 0`) üzərindən Docker network/container lifecycle, TTL/reaper, reset/extend, verify runner
- [x] `xterm.js` WebSocket terminal inteqrasiyası (HMAC imzalı ticket, Nginx WS proxy); `noVNC` GUI runtime placeholder kimi sənədləşdirilib
- [x] `cyberlab/m01-linux`, `cyberlab/m02-network`, `cyberlab/m03-windows-sim`, `cyberlab/m04-dev`, `cyberlab/m05-security` obrazları
- [x] M01 (6), M02 (8), M03 (5 — Samba/LDAP simulyatoru; tam Windows KVM VM PHASE 4-də), M04 (7), M05 (5) = 31 yeni dərs (ümumi 35 dərs)
- [x] `Phase2ContentImportTest`, `LabLifecycleApiTest`, `test_orchestrator_lifecycle.py`, `test_phase2_labs.py` və `test_phase2_e2e.py`

### PHASE 3: CTF və Blue Team (M10–M14: 25 dərs) — TAMAMLANDI
- [x] `FlagService`: deterministik per-user HMAC `CYBERLAB{...}` flag sistemi (DB-də yalnız `flag_hmac` / `submitted_hash`)
- [x] `GamificationService`: XP hesablaması (ipucu endirimi ilə), 5 defolt nişan (`Badge`), Leaderboard
- [x] `CtfController` və `InstructorController`: `/challenges`, `/challenges/{slug}`, `/challenges/{id}/submit`, `/hints/{id}/unlock`, `/challenges/{id}/writeups`, `/leaderboard`, `/instructor`
- [x] `cyberlab/m10-blueteam:latest` Docker obrazı (jq, gawk, file, binutils, openssl, xxd, strace, yara, pyyaml)
- [x] M10 (6), M11 (5), M12 (6), M13 (5), M14 (3) = 25 yeni dərs (ümumi 60 dərs, 11 modul)
- [x] `Phase3CtfAndInstructorTest`, `test_phase3_labs.py` və `test_phase3_e2e.py`

### PHASE 4: Red Team (M20–M23: 25 dərs) — TAMAMLANDI
- [x] Hesabat redaktoru (`/reports`, `POST /reports`, müəllim qiymətləndirməsi `POST /instructor/reports/{id}/grade`)
- [x] `cyberlab/m20-redteam:latest` Docker obrazı (`jq`, `gawk`, `file`, `binutils`, `openssl`, `xxd`, `curl`, `sqlite3`, `pyyaml`)
- [x] M20 (3), M21 (8), M22 (6), M23 (8) = 25 yeni dərs (ümumi 85 dərs, 15 modul); VM/AD/privesc dərsləri host təhlükəsizliyi üçün süni dataset simulyatoru kimi qurulub
- [x] `Phase4ReportsTest`, `test_phase4_labs.py` və `test_phase4_e2e.py`

### PHASE 5: Purple, Capstone, Cilalama (M30: 6 dərs) — TAMAMLANDI
- [x] Komandalar və CTF yarışları (`TeamController`: `/teams`, `POST /teams`, `POST /teams/join`)
- [x] PostgreSQL backup/restore skriptləri (`infra/backup/backup.sh`, `infra/backup/restore.sh` — SHA-256 checksum ilə)
- [x] M30 (6 dərs: Purple team, Təhlükəsizlik arxitekturası, DevSecOps, Standartlar və hüquq, Yekun capstone, Karyera və sertifikat) — **ümumi 91 dərs, 16 modul**
- [x] `Phase5TeamsAndEventsTest`, `test_phase5_labs.py` və `test_phase5_e2e.py`

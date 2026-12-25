# CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması

0 biliklə başlayan istifadəçini addım-addım **Foundations → Blue Team → Red Team → Purple Team** səviyyəsinə çatdıran, Azərbaycan dilində (texniki terminlər ingiliscə mötərizədə) qurulmuş öyrənmə, izolyasiyalı laboratoriya və CTF platforması.

> **Etik Xəbərdarlıq:** Bu platformadakı bütün praktiki tapşırıqlar, zəif tətbiqlər və simulyatorlar **yalnız izolyasiyalı laboratoriya daxilində** təhsil məqsədi ilə istifadə olunur. Real malware, real şəxs məlumatları və xarici hədəflərə icazəsiz hücum qəti qadağandır.

---

## Əsas Xüsusiyyətlər

- **91 dərs / 16 modul (`M00–M30`):** İzah, gündəlik həyatdan bənzətmə, diaqram, əmr/çıxış, hücum–aşkarlama–müdafiə baxışı, 8+ suallıq test (`quiz.yaml`), cheat sheet, laboratoriya, `verify.py` və həlldən sonra açılan `solution.md`.
- **İzolyasiyalı Laboratoriyalar (`Docker` + `xterm.js`):** Hər lab ayrıca `internal` Docker şəbəkəsində (`cap_drop: ALL`, `no-new-privileges`, CPU/RAM/PID limiti), brauzerdə HMAC-imzalı WebSocket `xterm.js` terminalı, `Start` / `Stop` / `Reset` / `Extend` (+30 dəq) / `Verify` düymələri və avtomatik TTL/orphan təmizləmə ilə işləyir.
- **Dinamik HMAC CTF Sistemi:** Hər istifadəçi üçün unikal `CYBERLAB{...}` flagı (`hash_equals` ilə sabit-vaxt yoxlaması; bazada yalnız `flag_hmac` / `submitted_hash`), ipucu açma (XP endirimi ilə), writeup-lar, nişanlar (`Badges`) və `/leaderboard`.
- **Öyrənmə Mühərriki və UX:** Ümumi və modul üzrə proqres barlı **Yol Xəritəsi (Roadmap)**, qeydlər, əlfəcinlər, **Aralıqlı Təkrar (Spaced Repetition)**, lüğət, cheat sheet kitabxanası, kod bloklarında **Kopyala** düyməsi, canlı CTF axtarış/filtri, `/reports` canlı Markdown önizləmə, qaranlıq/açıq tema və 360px mobil + desktop dəstəyi.
- **Rollar və İdarəetmə (`RBAC`):** `student`, `instructor` (writeup təsdiqi və hesabat qiymətləndirməsi `/instructor`), `admin` (məcburi TOTP 2FA, istifadəçi/rol idarəsi, bloklama, yarış yaratma, məzmun importu, Orchestrator `/v1/capabilities` statusu, audit jurnalı `/admin`).
- **Komandalar və CTF Yarışları:** `/teams` bölməsində komanda yaratma (SHA-256 hash-lı bir dəfəlik dəvət kodu), qoşulma və yarış siyahısı.
- **Real Zəif Veb Hədəf Tətbiqi:** `labs/vulnerable-apps/cyberlab-web-vuln/app.py` (`cyberlab/m20-redteam:latest` obrazında `/usr/local/bin/start-lab.sh` ilə avtomatik `127.0.0.1:8088` üzərində işə düşür — SQLi, IDOR/BOLA, Reflected XSS və daxili metadata SSRF; `M21-L02` və `M21-L05` labları birbaşa bu canlı endpointlərə qoşulub).
- **Sertifikat və Monitorinq:** `/certificate` (HMAC təsdiq kodlu, PDF kimi çap edilə bilən tamamlama sertifikatı) və Orchestrator `/metrics` (Prometheus formatında liveness/allowlist/KVM metrikləri).
- **VM/KVM/QEMU & `noVNC` Dəstəyi:** `cyberlab/novnc-desktop:latest` obrazı smoke-test üçün mövcuddur (`apps/orchestrator/app/vm_runtime.py`, `labs/vm-templates/Vagrantfile.example` və `qemu-launch.sh`, `snapshot=on`, `restrict=on`). Saxta `/ws/lab-instances/{id}/novnc` stub proxy yolu təhlükəsizlik təmizliyi zamanı silinib.

---

## Arxitektura

```text
Brauzer (360px mobil / desktop, Light & Dark)
   │
   ▼  (127.0.0.1:8080 — HTTP / WebSocket)
Nginx (Reverse Proxy, CSP, Security Headers, WS Proxy)
   ├──► web (Laravel 13, PHP 8.3-FPM) ──► postgres (PostgreSQL 17)
   │         │                       └──► redis (Redis 8, cache/queue)
   │         ├──► worker (Queue)
   │         └──► scheduler (TTL reaper: labs:reap)
   │
   └──► orchestrator (Python 3.12, FastAPI, Allowlist)
              │
              ▼  (internal docker_proxy_net)
        docker-socket-proxy (PRIVILEGED=0)
              │
              ▼
        İzolyasiyalı Lab Konteynerləri (internal: true, cap_drop: ALL, non-root student)
```

---

## Texnologiya Yığını

| Qat | Texnologiyalar |
|---|---|
| **Backend (`apps/web`)** | Laravel 13 (PHP 8.3+), PostgreSQL 17, Redis 8, Queue Worker, Scheduler |
| **Frontend** | Blade, Tailwind CSS v4, Vite, `@xterm/xterm` + `@xterm/addon-fit` |
| **Orchestrator (`apps/orchestrator`)** | Python 3.12, FastAPI, Docker SDK (`tecnativa/docker-socket-proxy`), VM/QEMU helper |
| **Reverse Proxy & Infra** | Nginx 1.27, Docker Compose, optional TLS/VPN prod overlay |
| **Testlər** | PHPUnit (`artisan test`), Pytest, Playwright (Chromium) |

---

## Sürətli Başlatma (`docker compose up -d`)

### 1. Əsas platformanı işə salın

```bash
git clone https://github.com/n4dlr/cyberlab-az.git
cd cyberlab-az
./scripts/init-env.sh
docker compose up -d --build
```

Platforma lokal olaraq bu ünvanda açılır: **`http://127.0.0.1:8080`** (lokal e-poçt sınağı üçün `Mailpit` UI: **`http://127.0.0.1:8025`**)

> İlk açılışda `./scripts/init-env.sh` güclü təsadüfi `APP_KEY`, `DB_PASSWORD`, `ORCH_SERVICE_TOKEN`, `ORCH_TERMINAL_SECRET` və `FLAG_HMAC_SECRET` dəyərlərini `.env` faylına (`chmod 600`) yazır. `web` konteyneri PostgreSQL migrasiyalarını icra edir və `content/` qovluğundakı bütün dərsləri (`M00–M30`, **91 dərs**, **16 modul**, `glossary.yaml`) avtomatik import edir.

### 2. Lab Docker obrazlarını build edin (istifadə etməzdən əvvəl)

```bash
docker build -t cyberlab/m00-base:latest       labs/base-images/m00-base
docker build -t cyberlab/m01-linux:latest      labs/base-images/m01-linux
docker build -t cyberlab/m02-network:latest    labs/base-images/m02-network
docker build -t cyberlab/m03-windows-sim:latest labs/base-images/m03-windows-sim
docker build -t cyberlab/m04-dev:latest        labs/base-images/m04-dev
docker build -t cyberlab/m05-security:latest   labs/base-images/m05-security
docker build -t cyberlab/m10-blueteam:latest   labs/base-images/m10-blueteam
docker build -t cyberlab/m20-redteam:latest    labs/base-images/m20-redteam
docker build -t cyberlab/novnc-desktop:latest  labs/base-images/novnc-desktop
```

### 3. Production / VPN TLS Overlay (istəyə bağlı)

```bash
docker compose -f docker-compose.yml -f infra/compose/docker-compose.prod.yml up -d
```

TLS nümunə konfiqurasiyası: [`infra/nginx/tls.conf.example`](infra/nginx/tls.conf.example)

---

## Kurikulum (`M00–M30`, 91 Dərs / 16 Modul)

| Phase | Modullar | Dərs sayı | Mövzular |
|---|---|---|---|
| **PHASE 1** | `M00` | 4 | Kompüter, say sistemləri, boot/firmware, virtualizasiya |
| **PHASE 2** | `M01–M05` | 31 | Linux (6), Şəbəkə (8), Windows (5), Proqramlaşdırma & veb (7), Təhlükəsizlik əsasları (5) |
| **PHASE 3** | `M10–M14` | 25 | SOC & log analizi (6), Aşkarlama mühəndisliyi (5), IR & forensika (6), Malware/Intel/Hunting (5), Hardening (3) |
| **PHASE 4** | `M20–M23` | 25 | Kəşfiyyat/enumeration (3), Veb hücumları (8), Sistem/şəbəkə hücumları (6), AD/pivot/cloud/mobile/hesabat (8) |
| **PHASE 5** | `M30` | 6 | Purple team, təhlükəsizlik arxitekturası, DevSecOps, standartlar/hüquq, yekun capstone, karyera |
| **Cəmi** | **16 modul** | **91 dərs** | **91 quiz, 91 lab, 91 CTF challenge** |

---

## Qovluq Strukturu

```text
apps/
  web/                # Laravel 13 veb tətbiqi (Blade, Tailwind, Vite, xterm.js)
  orchestrator/       # Python FastAPI Orchestrator (Docker lifecycle, WS terminal, VM caps)
content/
  glossary.yaml       # Terminlər lüğəti (20 termin)
  <lesson-id>/        # lesson.md, quiz.yaml, cheatsheet.md, lab.yaml, lab_setup.sh, verify.py, solution.md
labs/
  base-images/        # m00..m20 və novnc-desktop Dockerfile-ları
  vulnerable-apps/    # cyberlab-web-vuln (SQLi, IDOR, XSS, SSRF)
  vm-templates/       # Vagrantfile.example, qemu-launch.sh
infra/
  compose/            # php.ini, docker-compose.prod.yml
  nginx/              # Dockerfile, default.conf, tls.conf.example
  backup/             # backup.sh, restore.sh (SHA-256 checksum ilə)
tests/
  e2e/                # Playwright brauzer E2E testləri (PHASE 1–5)
  security/           # Compose, lab izolyasiya və real vuln app testləri
  load/               # run_load_test.sh (ApacheBench)
docs/                 # threat-model.md
PROGRESS.md           # İcra planı və tamamlanma qeydləri
DECISIONS.md          # Arxitektura qərarları
Makefile              # Sürətli idarəetmə əmrləri
docker-compose.yml    # Əsas Compose faylı
```

---

## Faydalı Əmrlər (`Makefile`, Backup & Yük Testi)

```bash
make up             # .env yaradır və bütün servisləri build edib işə salır
make down           # Servisləri dayandırır
make logs           # Logları canlı izləyir
make import-content # content/ qovluğundakı dərsləri yenidən import edir
make test-web       # Laravel Unit və Feature testləri
make test-orch      # FastAPI Orchestrator pytest testləri
make test-security  # Təhlükəsizlik və izolyasiyalı Docker lab testləri
make test-e2e       # Playwright E2E testləri (canlı Docker stack üzərində)

# PostgreSQL Backup & Restore (SHA-256 yoxlamalı)
./infra/backup/backup.sh ./backups
./infra/backup/restore.sh ./backups/cyberlab_pg_<timestamp>.sql.gz

# HTTP Yük testi (ApacheBench)
./tests/load/run_load_test.sh http://127.0.0.1:8080
```

---

## Təhlükəsizlik Nəzarətləri

- **Şəbəkə izolyasiyası:** Hər lab instansiyası ayrıca `internal: true` Docker şəbəkəsində; internet, host və platforma DB-si əlçatmazdır.
- **Konteyner sərtləşdirməsi:** `privileged`, host network/PID və lab daxilində `docker.sock` qadağandır; `cap_drop: ALL`, `no-new-privileges: true`, CPU/RAM/PID limitləri və qeyri-root `student` istifadəçisi məcburidir. `lab_setup.sh` qeyri-root `student` istifadəçisi ilə icra olunur, xəta olduqda instansiya `failed` statusu alır və konteyner/şəbəkə dərhal silinir.
- **Kənar yoxlama (Externalized Verify):** `verify.py` və `solution.md` tələbə konteynerinə ümumiyyətlə köçürülmür. Orchestrator `verify_instance` zamanı yalnız `/lab/workspace` arxivini `safe_extract_tar` ilə (2 MiB limit; symlink, hardlink, device fayl və path traversal bloklanır) kənara çıxarır və etibarlı server `verify.py` skriptini ayrıca subprocess-də (`timeout=10s`) icra edir.
- **Socket və WS təhlükəsizliyi:** `orchestrator` Docker API ilə yalnız `tecnativa/docker-socket-proxy` (`PRIVILEGED: 0`, daxili `docker_proxy_net`) üzərindən danışır; yalnız allowlist-dəki obrazlar qəbul edilir və hər konteyner yaradılmadan əvvəl [`apps/orchestrator/app/docker_policy.py`](apps/orchestrator/app/docker_policy.py) avtorizasiya qatı (`cap_drop=ALL`, `no-new-privileges`, `privileged=false`, qadağan edilmiş mount/namespace və CPU/RAM/PID limitləri) tərəfindən yoxlanılır. İstehsalatda rootless Docker daemon üçün [`infra/compose/docker-compose.rootless.yml`](infra/compose/docker-compose.rootless.yml) overlay-ı mövcuddur. Terminal WebSocket biletləri **bir dəfəlikdir (single-use)** və `Origin` başlığı yoxlanılır.
- **Secret-lər və Mailpit:** `docker-compose.yml` və `.env.example` fayllarından standart/zəif secret-lər silinib; [`scripts/init-env.sh`](scripts/init-env.sh) kriptoqrafik təsadüfi açarlar yaradır, `production`/`staging` rejimində Orchestrator zəif/boş secret ilə başlamır. Lokal e-poçt (parol bərpası) sınağı üçün `Mailpit` (`127.0.0.1:8025`) Compose-a əlavə edilib.
- **Rəsmi Docker obrazlarının pinlənməsi:** `postgres:17-alpine`, `redis:8-alpine`, `tecnativa/docker-socket-proxy` obrazları `sha256` digest ilə pinlənib; `axllent/mailpit:v1.21.8` konkret versiya ilə sabitləşdirilib.
- **Paralel `Start` qoruması:** `LabController::start` əməliyyatı `DB::transaction` + `lockForUpdate()` istifadə edir; `starting` instansiyaları təkrar istifadə olunur və aktiv limit aşılmır (`LabStartConcurrencyTest`).
- **Web və Auth təhlükəsizliyi:** Argon2id parol hash-i, CSRF, strict CSP (`script-src 'self'` — `'unsafe-inline'` silinib), rate limiting, admin üçün məcburi TOTP 2FA (aktiv və təsdiqlənməmiş sessiyada `/2fa/setup` və `/auth/2fa/enable` `403` qaytarır, müştəri `secret`-i rədd edilir, TOTP replay qoruması və 8 bir dəfəlik hash-lı recovery kod əlavə edilib), parol bərpası tokenlərinin e-poçtla göndərilməsi, ilk girişdə etik qaydalar qəbulu, HMAC-imzalı dinamik flaglar (loglarda və DB-də açıq flag saxlanılmır).
- **Lab və Quiz düzgünlüyü:** TTL `reaper` və aktiv instansiya yoxlamaları `running` ilə yanaşı `starting` statusunu da nəzərə alır. Quiz cavabları hər cəhddə server tərəfində qarışdırılır (`shuffle()`).
- **Lokal defolt:** Platforma ilkin olaraq yalnız `127.0.0.1:8080` üzərində bind olunur.

---

## Son Yoxlama Nəticələri

| Yoxlama | Nəticə |
|---|---|
| `cd apps/web && php artisan test` | **24/24 passed** (`462 assertions`, o cümlədən `TwoFactorSecurityTest`, `LabStartConcurrencyTest`) |
| `orchestrator` pytest | **29/29 passed** (`docker_policy`, `validate_runtime_secrets`, allowlist, lifecycle, single-use WS ticket, `safe_extract_tar`, VM runtime) |
| **91 lab real Docker external-verify sweep** | **91/91 passed** (`0` sızdırılmış `verify.py`/`solution.md`, `0` həllsiz keçən lab, `0` qalıq konteyner; `m00–m05` base obrazlarında `/lab/fixtures` icazə xətası kök səbəbindən düzəldildi) |
| Lighthouse Mobil Auditi (`http://127.0.0.1:8080/`) | **Performance: 98**, **Accessibility: 100**, **Best Practices: 100**, **SEO: 100** (`meta-description` və `label-content-name-mismatch`: `1.0`) |
| `tests/e2e/` (PHASE 1–5, Playwright) | **5/5 passed** (`35.93s`, sonda artıq `cyberlab-inst-*` konteyneri yoxdur) |
| Mailpit & Strict CSP yoxlaması | `MAILPIT_HTTP=200` (`127.0.0.1:8025`), `MAIL_HOST=mailpit:1025`, `script-src 'self'` (`'unsafe-inline'` yoxdur) |
| Responsiv üfüqi overflow (`360px / 768px / 1440px`) | Hamısı `False` (ekran şəkilləri vizual yoxlanılıb) |
| `tests/security/test_vulnerable_web_app.py` | **1 passed** (SQLi, IDOR, XSS, SSRF — `--network none`) |
| `tests/security/` (PHASE 3–5, əvvəlki yoxlama) | PHASE 3: **2 passed**, PHASE 4: **2 passed**, PHASE 5: **2 passed** |
| `cyberlab/m20-redteam:latest` auto-start | `GET http://127.0.0.1:8088/health` → `{"status": "ok"}` (`--network none`) |
| `cyberlab/novnc-desktop:latest` smoke-test | `GET /vnc.html` → `200 OK` (`17810` bayt, `--network none`) |
| Backup & Restore sınağı | `sql.gz` + `.sha256` təsdiqləndi, `lessons=91, modules=16, challenges=91` |
| ApacheBench yük testi | `/` → `136.88 req/s` (`0` xəta, p95=`214ms`), `/login` → `521.34 req/s` (`0` xəta, p95=`23ms`) |

API OpenAPI spesifikasiyası canlı stack-də mövcuddur: `http://127.0.0.1:8080/api/openapi.json`

---

## Təhlükəsizlik Qeydi & Məlum Məhdudiyyətlər

- Windows, AD, kernel/privesc və VM qeydli dərslərin defolt runtime-ı host təhlükəsizliyi üçün izolyasiyalı Docker simulyatorlarında saxlanılıb. KVM/QEMU dəstəkli ayrıca hostda VM işə salmaq üçün [`apps/orchestrator/app/vm_runtime.py`](apps/orchestrator/app/vm_runtime.py) və [`labs/vm-templates/`](labs/vm-templates/) (`Vagrantfile.example`, `qemu-launch.sh`) mövcuddur.
- İstehsalatda rootless Docker daemon üçün [`infra/compose/docker-compose.rootless.yml`](infra/compose/docker-compose.rootless.yml) overlay-ı və `docker_policy.py` avtorizasiya qatı əlavə edilib; yerli hostda build olunan `cyberlab/*:latest` obrazları lokal Docker registry olmadığı üçün tag ilə istifadə olunur (xarici baza obrazları `postgres`, `redis`, `docker-socket-proxy` `sha256` digest ilə pinlənib).
- Əlavə edilmiş UI/UX yeniləmələri: `360px` terminal önizləmə başlığında `truncate`/`whitespace-nowrap` düzəlişi, yığılan desktop sidebar (`#sidebar-toggle`), ölçüsü dəyişən lab split-screen (`#lab-split-handle`), mobil terminal klaviatura paneli (`Tab`, `Ctrl`, `Esc`, oxlar, `|`, `/`) və bir ekranda bir sual quiz stepper-i. Rəsmi Lighthouse CLI mobil auditi icra olundu (**Performance 98 / Accessibility 100 / Best Practices 100 / SEO 100**).

## Lisenziya

Bu layihə [`MIT License`](LICENSE) altında lisenziyalaşdırılıb.

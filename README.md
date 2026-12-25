<div align="center">

<img src="docs/assets/banner.svg" alt="CyberLab AZ Banner" width="100%" />

<br /><br />

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![FastAPI](https://img.shields.io/badge/FastAPI-Python%203.12-009688?style=for-the-badge&logo=fastapi&logoColor=white)
![PostgreSQL 17](https://img.shields.io/badge/PostgreSQL-17-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![Redis 8](https://img.shields.io/badge/Redis-8-DC382D?style=for-the-badge&logo=redis&logoColor=white)
![Tailwind CSS v4](https://img.shields.io/badge/Tailwind-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Isolated-2496ED?style=for-the-badge&logo=docker&logoColor=white)

![Lessons](https://img.shields.io/badge/Dərslər-91%20%2F%2016%20Modul-38bdf8?style=flat-square)
![Labs Verified](https://img.shields.io/badge/Docker%20Labs-91%2F91%20Verified-34d399?style=flat-square)
![Lighthouse](https://img.shields.io/badge/Lighthouse%20Mobile-98%20%7C%20100%20%7C%20100%20%7C%20100-10b981?style=flat-square&logo=lighthouse&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-24%2F24%20passed-22c55e?style=flat-square)
![Pytest](https://img.shields.io/badge/Pytest-29%2F29%20passed-22c55e?style=flat-square)
![Playwright](https://img.shields.io/badge/Playwright%20E2E-5%2F5%20passed-22c55e?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

<br />

[Xüsusiyyətlər](#-əsas-xüsusiyyətlər) •
[Arxitektura](#-arxitektura) •
[Sürətli Başlatma](#-sürətli-başlatma) •
[Kurikulum](#-kurikulum-m00m30) •
[Təhlükəsizlik](#-təhlükəsizlik-nəzarətləri) •
[Test Nəticələri](#-son-yoxlama-nəticələri)

<br />

</div>

> [!IMPORTANT]
> **Etik Xəbərdarlıq:** Bu platformadakı bütün praktiki tapşırıqlar, zəif tətbiqlər və simulyatorlar **yalnız izolyasiyalı laboratoriya daxilində** təhsil məqsədi ilə istifadə olunur. Real malware, real şəxs məlumatları və xarici hədəflərə icazəsiz hücum qəti qadağandır.

---

## 📊 Layihə Bir Baxışda

| 🎓 Kurikulum | 🐳 Laboratoriyalar | 🚩 CTF Mühərriki | ⚡ Keyfiyyət |
| :---: | :---: | :---: | :---: |
| **91 dərs / 16 modul** | **91/91 Docker-də təsdiqlənib** | **91 dinamik HMAC flag** | **Lighthouse 98 / 100 / 100 / 100** |
| `M00–M30` (Foundations → Purple) | `internal: true`, `cap_drop: ALL` | `0` sızan `verify.py` / `solution.md` | `360px` mobil + desktop |

---

## ✨ Əsas Xüsusiyyətlər

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>📚 Tam Azərbaycan Dilli Kurikulum</h3>
      <ul>
        <li><b>91 dərs / 16 modul (<code>M00–M30</code>)</b> — texniki terminlər ingiliscə mötərizədə</li>
        <li>İzah, bənzətmə, diaqram, əmr/çıxış, hücum–aşkarlama–müdafiə baxışı</li>
        <li>Serverdə qarışdırılan <b>8+ suallıq test (<code>quiz.yaml</code>)</b> və bir ekranda bir sual stepper</li>
        <li>Cheat sheet, aralıqlı təkrar, lüğət, qeydlər və əlfəcinlər</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>🐳 İzolyasiyalı Laboratoriyalar</h3>
      <ul>
        <li>Brauzerdə bir dəfəlik HMAC biletli <b><code>xterm.js</code></b> WebSocket terminalı</li>
        <li>Ölçüsü dəyişən <b>split-screen</b> və mobil köməkçi düymələr (<code>Tab</code>, <code>Ctrl</code>, <code>Esc</code>, oxlar, <code>|</code>, <code>/</code>)</li>
        <li><b>Start / Stop / Reset / Extend (+30 dəq) / Verify</b> və avtomatik TTL reaper</li>
        <li><code>verify.py</code> və <code>solution.md</code> konteynerə <b>heç vaxt</b> köçürülmür</li>
      </ul>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <h3>🚩 Dinamik HMAC CTF &amp; Reytinq</h3>
      <ul>
        <li>Hər istifadəçi üçün unikal <code>CYBERLAB{...}</code> flagı (<code>hash_equals</code>)</li>
        <li>İpucu açma (XP endirimi ilə), writeup-lar, nişanlar və canlı <b><code>/leaderboard</code></b></li>
        <li><b>Komandalar (<code>/teams</code>)</b> və CTF yarışları (SHA-256 hash-lı dəvət kodu)</li>
        <li><b><code>/certificate</code></b> — HMAC təsdiq kodlu, PDF kimi çap edilən sertifikat</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>🧑‍💼 RBAC, Canlı Hədəf &amp; UX</h3>
      <ul>
        <li><b>Rollar:</b> <code>student</code>, <code>instructor</code> (<code>/instructor</code>), <code>admin</code> (məcburi 2FA, <code>/admin</code>)</li>
        <li>Canlı zəif veb hədəf: <code>cyberlab-web-vuln</code> (<b>SQLi, IDOR, XSS, SSRF</b> — <code>127.0.0.1:8088</code>)</li>
        <li>Yığılan desktop sidebar, <b><code>Ctrl+K</code></b> sürətli axtarış, qaranlıq/açıq tema</li>
        <li>Canlı Markdown önizləməli hesabat redaktoru (<code>/reports</code>) və <b>Mailpit</b></li>
      </ul>
    </td>
  </tr>
</table>

---

## 🏗️ Arxitektura

```mermaid
flowchart LR
    U["Brauzer (360px / Desktop)<br/>Dark & Light Theme"] -->|HTTP / WS<br/>127.0.0.1:8080| N["Nginx 1.27<br/>Strict CSP + WS Proxy"]

    N -->|PHP-FPM| W["web (Laravel 13)<br/>Blade + Tailwind v4 + xterm.js"]
    N -->|WS /api| O["orchestrator<br/>FastAPI + docker_policy.py"]

    W --> PG[("PostgreSQL 17<br/>(sha256 pinned)")]
    W --> R[("Redis 8<br/>(sha256 pinned)")]
    W --> M["Mailpit v1.21.8<br/>127.0.0.1:8025"]
    WK["worker (Queue)"] --> R
    SC["scheduler (labs:reap)"] --> PG

    O -->|docker_proxy_net| DP["docker-socket-proxy<br/>PRIVILEGED=0 (sha256 pinned)"]
    DP --> L["İzolyasiyalı Lab Konteynerləri<br/>internal: true · cap_drop: ALL · non-root"]
```

<p align="center">
  <img src="docs/assets/lab-flow.svg" alt="CyberLab AZ Lab Lifecycle Axını" width="100%" />
</p>

### Texnologiya Yığını

| Qat | Texnologiyalar |
| :--- | :--- |
| **Backend (`apps/web`)** | Laravel 13 (PHP 8.3+), PostgreSQL 17, Redis 8, Queue Worker, Scheduler |
| **Frontend** | Blade, Tailwind CSS v4, Vite, `@xterm/xterm` + `@xterm/addon-fit` |
| **Orchestrator (`apps/orchestrator`)** | Python 3.12, FastAPI, Docker SDK, `docker_policy.py` avtorizasiya qatı, VM/QEMU helper |
| **Infra & Proxy** | Nginx 1.27, Docker Compose, Mailpit v1.21.8, TLS & Rootless Docker overlay |
| **Testlər** | PHPUnit (`artisan test`), Pytest, Playwright (Chromium), Lighthouse CLI |

---

## 🚀 Sürətli Başlatma

### 1. Əsas platformanı işə salın

```bash
git clone https://github.com/n4dlr/cyberlab-az.git
cd cyberlab-az
./scripts/init-env.sh
docker compose up -d --build
```

| Servis | Ünvan |
| :--- | :--- |
| 🌐 **CyberLab AZ** | http://127.0.0.1:8080 |
| 📧 **Mailpit (lokal e-poçt)** | http://127.0.0.1:8025 |
| 📘 **OpenAPI spesifikasiyası** | http://127.0.0.1:8080/api/openapi.json |
| 📈 **Orchestrator metrikləri** | `http://orchestrator:8000/metrics` *(daxili)* |

> [!TIP]
> `./scripts/init-env.sh` avtomatik olaraq güclü təsadüfi `APP_KEY`, `DB_PASSWORD`, `ORCH_SERVICE_TOKEN`, `ORCH_TERMINAL_SECRET` və `FLAG_HMAC_SECRET` dəyərlərini `.env` faylına (`chmod 600`) yazır. İlk açılışda migrasiyalar və **91 dərs / 16 modul / `glossary.yaml`** avtomatik import olunur.

<details>
<summary><b>2. Lab Docker obrazlarını build edin (açmaq üçün klikləyin)</b></summary>

```bash
docker build -t cyberlab/m00-base:latest        labs/base-images/m00-base
docker build -t cyberlab/m01-linux:latest       labs/base-images/m01-linux
docker build -t cyberlab/m02-network:latest     labs/base-images/m02-network
docker build -t cyberlab/m03-windows-sim:latest labs/base-images/m03-windows-sim
docker build -t cyberlab/m04-dev:latest         labs/base-images/m04-dev
docker build -t cyberlab/m05-security:latest    labs/base-images/m05-security
docker build -t cyberlab/m10-blueteam:latest    labs/base-images/m10-blueteam
docker build -t cyberlab/m20-redteam:latest     labs/base-images/m20-redteam
docker build -t cyberlab/novnc-desktop:latest   labs/base-images/novnc-desktop
```

</details>

<details>
<summary><b>3. Production TLS və Rootless Docker Overlay (istəyə bağlı)</b></summary>

```bash
# TLS / VPN prod overlay
docker compose -f docker-compose.yml -f infra/compose/docker-compose.prod.yml up -d

# Rootless Docker daemon overlay
ROOTLESS_DOCKER_SOCK=/run/user/1000/docker.sock \
  docker compose -f docker-compose.yml -f infra/compose/docker-compose.rootless.yml up -d
```

TLS nümunə konfiqurasiyası: [`infra/nginx/tls.conf.example`](infra/nginx/tls.conf.example)

</details>

---

## 🗺️ Kurikulum (`M00–M30`)

<p align="center">
  <img src="docs/assets/roadmap.svg" alt="CyberLab AZ 5-Mərhələli Kurikulum Yol Xəritəsi" width="100%" />
</p>

| Phase | Modullar | Dərs | Əsas Mövzular |
| :--- | :--- | :---: | :--- |
| **PHASE 1** | `M00` | **4** | Kompüter, say sistemləri, boot/firmware, virtualizasiya |
| **PHASE 2** | `M01–M05` | **31** | Linux (6), Şəbəkə (8), Windows (5), Proqramlaşdırma & veb (7), Təhlükəsizlik əsasları (5) |
| **PHASE 3** | `M10–M14` | **25** | SOC & log analizi (6), Aşkarlama mühəndisliyi (5), IR & forensika (6), Malware/Intel/Hunting (5), Hardening (3) |
| **PHASE 4** | `M20–M23` | **25** | Kəşfiyyat/enumeration (3), Veb hücumları (8), Sistem/şəbəkə hücumları (6), AD/pivot/cloud/mobile/hesabat (8) |
| **PHASE 5** | `M30` | **6** | Purple team, təhlükəsizlik arxitekturası, DevSecOps, standartlar/hüquq, yekun capstone, karyera |
| **Cəmi** | **16 modul** | **91** | **91 quiz · 91 lab · 91 CTF challenge** |

---

<details>
<summary><b>📁 Qovluq Strukturu (açmaq üçün klikləyin)</b></summary>

```text
apps/
  web/                # Laravel 13 veb tətbiqi (Blade, Tailwind v4, Vite, xterm.js)
  orchestrator/       # Python FastAPI Orchestrator (Docker policy, lifecycle, WS terminal, VM caps)
content/
  glossary.yaml       # Terminlər lüğəti (20 termin)
  <lesson-id>/        # lesson.md, quiz.yaml, cheatsheet.md, lab.yaml, lab_setup.sh, verify.py, solution.md
labs/
  base-images/        # m00..m20 və novnc-desktop Dockerfile-ları
  vulnerable-apps/    # cyberlab-web-vuln (SQLi, IDOR, XSS, SSRF)
  vm-templates/       # Vagrantfile.example, qemu-launch.sh
infra/
  compose/            # php.ini, docker-compose.prod.yml, docker-compose.rootless.yml
  nginx/              # Dockerfile, default.conf, tls.conf.example
  backup/             # backup.sh, restore.sh (SHA-256 checksum ilə)
scripts/
  init-env.sh         # Kriptoqrafik təsadüfi secret generatoru (chmod 600)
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

</details>

---

## 🧪 Canlı Lab Nümunəsi (`M21-L02` — SQL Injection)

```bash
# 1. İzolyasiyalı m20-redteam konteynerində yerli hədəfi yoxla
student@cyberlab-m21-l02:/lab/workspace$ curl -s http://127.0.0.1:8088/health
{"status": "ok"}

# 2. UNION SELECT ilə INTERNAL_VAULT qeydini çıxar və workspace-ə yaz
student@cyberlab-m21-l02:/lab/workspace$ curl -sgG "http://127.0.0.1:8088/search" \
  --data-urlencode "q=' UNION SELECT id, secret_note FROM products WHERE name='INTERNAL_VAULT'--" \
  | jq -r '.results[][1]' | grep -o 'FLAG{[^}]*}' > /lab/workspace/answer.txt

# 3. Kənar Orchestrator yoxlaması (verify.py konteynerin XARİCİNDƏ icra olunur)
✓ PASS: Live SQL Injection yoxlaması uğurla keçdi!
→ Dinamik flagınız: CYBERLAB{ctf-m21-l02_••••••••••••••••}
```

---

## 🛠️ Faydalı Əmrlər

```bash
make up             # ./scripts/init-env.sh + docker compose up -d --build
make down           # Servisləri dayandırır
make logs           # Logları canlı izləyir
make import-content # content/ qovluğundakı dərsləri yenidən import edir
make test-web       # Laravel Unit & Feature testləri (PHPUnit)
make test-orch      # FastAPI Orchestrator testləri (Pytest)
make test-security  # Təhlükəsizlik və izolyasiyalı Docker lab testləri
make test-e2e       # Playwright E2E testləri (canlı stack üzərində)

# PostgreSQL Backup & Restore (SHA-256 yoxlamalı)
./infra/backup/backup.sh ./backups
./infra/backup/restore.sh ./backups/cyberlab_pg_<timestamp>.sql.gz

# HTTP Yük testi (ApacheBench)
./tests/load/run_load_test.sh http://127.0.0.1:8080
```

---

## 🔒 Təhlükəsizlik Nəzarətləri

<p align="center">
  <img src="docs/assets/security.svg" alt="CyberLab AZ 5-qatlı müdafiə modeli" width="100%" />
</p>

- **Şəbəkə izolyasiyası:** Hər lab instansiyası ayrıca `internal: true` Docker şəbəkəsində işləyir; internet, host və platforma DB-si əlçatmazdır.
- **Konteyner sərtləşdirməsi:** `privileged`, host network/PID və `docker.sock` qadağandır; `cap_drop: ALL`, `no-new-privileges: true`, CPU/RAM/PID limitləri və qeyri-root `student` istifadəçisi məcburidir.
- **Kənar yoxlama (`Externalized Verify`):** `verify.py` və `solution.md` konteynerə köçürülmür. Orchestrator yalnız workspace arxivini `safe_extract_tar` (2 MiB limit; symlink, hardlink, device fayl və path traversal bloklanır) ilə çıxarır və etibarlı server `verify.py` skriptini ayrıca subprocess-də (`timeout=10s`) icra edir.
- **Docker Policy & Rootless:** [`docker_policy.py`](apps/orchestrator/app/docker_policy.py) hər konteyner yaradılmadan əvvəl bütün izolyasiya qaydalarını yoxlayır; [`docker-compose.rootless.yml`](infra/compose/docker-compose.rootless.yml) rootless daemon dəstəyi verir.
- **Secret-lər & Digest pinləmə:** Standart secret-lər silinib (`init-env.sh`), `production`/`staging` rejimində zəif secret bloklanır. `postgres:17-alpine`, `redis:8-alpine` və `tecnativa/docker-socket-proxy` `sha256` digest ilə pinlənib.
- **Web & Auth:** Argon2id, CSRF, strict CSP (`script-src 'self'`), rate limit, admin üçün məcburi TOTP 2FA (`403` bypass qoruması, replay müdafiəsi, 8 bir dəfəlik recovery kod), bir dəfəlik WS terminal bileti + `Origin` yoxlaması, `DB::transaction` + `lockForUpdate()` paralel `Start` kilidi, serverdə qarışdırılan quiz cavabları və e-poçtla parol bərpası (`Mailpit`).

---

## ✅ Son Yoxlama Nəticələri

<p align="center">
  <img src="docs/assets/metrics.svg" alt="CyberLab AZ Lighthouse və Test Metrikləri" width="100%" />
</p>

| Yoxlama | Nəticə |
| :--- | :--- |
| `cd apps/web && php artisan test` | **24/24 passed** (`462 assertions` — `TwoFactorSecurityTest`, `LabStartConcurrencyTest` daxil) |
| `orchestrator` pytest | **29/29 passed** (`docker_policy`, `validate_runtime_secrets`, WS ticket, `safe_extract_tar`, VM runtime) |
| **91 lab real Docker external-verify sweep** | **91/91 passed** (`0` sızan `verify.py`/`solution.md`, `0` həllsiz keçən, `0` qalıq konteyner) |
| **Lighthouse Mobil Auditi** | **Performance: 98 · Accessibility: 100 · Best Practices: 100 · SEO: 100** |
| `tests/e2e/` (PHASE 1–5, Playwright) | **5/5 passed** (`35.93s`, qalıq `cyberlab-inst-*` yoxdur) |
| Mailpit & Strict CSP | `MAILPIT_HTTP=200` (`127.0.0.1:8025`), `script-src 'self'` (`'unsafe-inline'` yoxdur) |
| Responsiv overflow (`360px / 768px / 1440px`) | Hamısı `False` |
| `test_vulnerable_web_app.py` | **1 passed** (SQLi, IDOR, XSS, SSRF — `--network none`) |
| `cyberlab/m20-redteam:latest` auto-start | `GET http://127.0.0.1:8088/health` → `{"status": "ok"}` |
| Backup & Restore sınağı | `sql.gz` + `.sha256` təsdiqləndi (`lessons=91, modules=16, challenges=91`) |
| ApacheBench yük testi | `/` → `136.88 req/s` (`0` xəta, p95=`214ms`) · `/login` → `521.34 req/s` (`0` xəta, p95=`23ms`) |

---

## 👥 Rollar və İcazələr (`RBAC`)

| İmkan | `student` | `instructor` | `admin` |
| :--- | :---: | :---: | :---: |
| Dərslər, Quiz (serverdə qarışdırılan), Roadmap | ✅ | ✅ | ✅ |
| İzolyasiyalı Docker Lab & `xterm.js` terminal | ✅ | ✅ | ✅ |
| Dinamik HMAC CTF, İpucular, Komanda, Sertifikat | ✅ | ✅ | ✅ |
| Writeup təsdiqi & Hesabat qiymətləndirmə (`/instructor`) | ❌ | ✅ | ✅ |
| İstifadəçi/Rol idarəsi, Yarış, Məzmun importu (`/admin`) | ❌ | ❌ | ✅ |
| Məcburi TOTP 2FA (replay qoruması + 8 recovery kod) | İsteğe bağlı | İsteğe bağlı | **Məcburi** |

---

## ⚠️ Təhlükəsizlik Qeydi & Məlum Məhdudiyyətlər

> [!NOTE]
> - **VM / AD / Kernel Runtime:** Windows, AD, kernel/privesc və VM qeydli dərslərin defolt runtime-ı host təhlükəsizliyi üçün izolyasiyalı Docker simulyatorlarında saxlanılıb. KVM/QEMU dəstəkli ayrıca hostda VM işə salmaq üçün [`apps/orchestrator/app/vm_runtime.py`](apps/orchestrator/app/vm_runtime.py) və [`labs/vm-templates/`](labs/vm-templates/) (`Vagrantfile.example`, `qemu-launch.sh`) mövcuddur.
> - **Lokal lab obrazları:** Yerli hostda build olunan `cyberlab/*:latest` obrazları lokal Docker registry olmadığı üçün tag ilə istifadə olunur (xarici baza obrazları `postgres`, `redis`, `docker-socket-proxy` `sha256` digest ilə pinlənib).

---

<details>
<summary><b>❓ Tez-tez Verilən Suallar &amp; Troubleshooting</b></summary>

- **Köhnə CSS/JS görünür?** Brauzerdə `Ctrl+Shift+R` ilə səhifəni yeniləyin.
- **Parol bərpası e-poçtu hara gedir?** Lokal mühitdə bütün e-poçtlar **Mailpit**-ə düşür: http://127.0.0.1:8025
- **`docker compose up` secret xətası verir?** Əvvəlcə `./scripts/init-env.sh` skriptini işə salın — avtomatik təsadüfi açarlar yaradacaq.
- **Lab `verify` xətası və ya köhnə qalıq konteynerlər?** `scheduler` hər dəqiqə `labs:reap` ilə yetim və müddəti bitmiş resursları təmizləyir.

</details>

---

<div align="center">

## 📄 Lisenziya

Bu layihə [`MIT License`](LICENSE) altında lisenziyalaşdırılıb.

<br />

<sub><b>CyberLab AZ</b> — Etik kibertəhlükəsizlik təhsili üçün sevgi ilə hazırlanıb.</sub>

</div>

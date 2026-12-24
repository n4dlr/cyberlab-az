# CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması

0 biliklə başlayan istifadəçini addım-addım Red və Blue Team üzrə peşəkar səviyyəyə çatdıran Azərbaycan dilində öyrənmə və izolyasiyalı laboratoriya platforması.

## Texnologiya Yığını
- **Web Backend:** Laravel 13 (PHP 8.3+), PostgreSQL 17, Redis 8, Queue Worker, Scheduler
- **Frontend:** Blade + Tailwind CSS (Vite ilə lokal yığılır), Light/Dark tema, 360px mobil + desktop
- **Orchestrator:** Python 3.12 + FastAPI (allowlist əsaslı lab idarəetməsi)
- **Reverse Proxy:** Nginx (yalnız `127.0.0.1` üzərində bind edilir, CSP/security headers)

## Sürətli Başlatma (`docker compose up -d`)

```bash
cp .env.example .env
docker compose up -d --build
```

Platforma lokal olaraq bu ünvanda açılır: `http://127.0.0.1:8080`

> İlk dəfə açıldıqda konteyner PostgreSQL migrasiyalarını icra edir və `content/` qovluğundakı dərsləri (`M00-L01` .. `M30-L06`, ümumi 91 dərs + `glossary.yaml`) avtomatik import edir.

### Faydalı `Makefile` Əmrləri

```bash
make up             # .env yaradır və bütün servisləri işə salır
make import-content # content/ qovluğundakı dərsləri yenidən import edir
make test-web       # Laravel Unit və Feature testləri
make test-orch      # FastAPI Orchestrator pytest testləri
make test-security  # Bölmə 6 təhlükəsizlik və M00 izolyasiyalı Docker lab testləri
make test-e2e       # Playwright E2E testləri (canlı Docker stack üzərində)
```

## Qovluq Strukturu

- `apps/web/` — Laravel 13 veb tətbiqi
- `apps/orchestrator/` — Python FastAPI lab orchestrator servisi
- `content/<lesson-id>/` — Dərs, test, cheat sheet, lab, `verify.py` və `solution.md` faylları
- `labs/base-images/` — İzolyasiyalı lab Docker obrazları (`cyberlab/m00-base`, `m01-linux`, `m02-network`, `m03-windows-sim`, `m04-dev`, `m05-security`, `m10-blueteam`, `m20-redteam`)
- `infra/` — Nginx, PHP və backup konfiqurasiyaları
- `tests/security/` — Bölmə 6 təhlükəsizlik və lab izolyasiya testləri
- `tests/e2e/` — Playwright brauzer E2E testləri

## Cari Vəziyyət (Bütün 5 PHASE Tamamlanıb)
- **PHASE 1** (Skelet, Compose, CI, 34 DB cədvəli, Argon2id Auth, RBAC, Admin məcburi TOTP 2FA, Etik qaydalar, Məzmun importu, Roadmap/Dərs/Test/Təkrar/Lüğət/Cheat Sheet/Profil/Admin UX, `M00` = 4 dərs) tamamlandı.
- **PHASE 2** (FastAPI Orchestrator `docker-socket-proxy` üzərindən tam Docker lifecycle, `internal` şəbəkə, `cap_drop ALL`, `no-new-privileges`, CPU/RAM/PID limitləri, TTL/orphan reaper, `xterm.js` HMAC-imzalı WebSocket terminal, `M01–M05` = 31 dərs) tamamlandı.
- **PHASE 3** (Per-user HMAC `CYBERLAB{...}` Flag sistemi, İpucu açma və XP endirimi, Writeup-lar, Nişanlar, Leaderboard `/leaderboard`, Müəllim paneli `/instructor`, `cyberlab/m10-blueteam:latest`, `M10–M14` = 25 Blue Team dərsi) tamamlandı.
- **PHASE 4** (Hesabat redaktoru `/reports`, `POST /reports`, müəllim qiymətləndirməsi, `cyberlab/m20-redteam:latest`, `M20–M23` = 25 Red Team dərsi) tamamlandı.
- **PHASE 5** (Komandalar və CTF yarışları `/teams`, `POST /teams`, `POST /teams/join`, `infra/backup/backup.sh` & `restore.sh`, `M30` = 6 Purple/Capstone dərsi — **ümumi 91 dərs, 16 modul**) tamamlandı.
- **Məhdudiyyətlərin həlli və əlavə imkanlar:**
  - **`noVNC` qrafik masaüstü obrazı:** `cyberlab/novnc-desktop:latest` (`xvfb`, `openbox`, `x11vnc`, `websockify`, `novnc`) build edildi və `--network none --cap-drop ALL --security-opt no-new-privileges:true` altında yoxlanıldı (`GET /vnc.html` → `200 OK`, `17810` bayt).
  - **VM/KVM/QEMU dəstəyi:** `apps/orchestrator/app/vm_runtime.py`, `GET /v1/capabilities`, `labs/vm-templates/Vagrantfile.example` və `labs/vm-templates/qemu-launch.sh` (`snapshot=on`, `restrict=on` internetsiz şəbəkə) əlavə edildi. Hostda `/dev/kvm`, `qemu-system-x86_64` və `virsh` mövcuddur; dərslərin defolt Docker simulyatorları da təhlükəsizlik üçün saxlanılıb.
  - **Canlı Backup & Restore:** `infra/backup/backup.sh` ilə alınan `sql.gz` və `.sha256` yoxlanılıb müvəqqəti `cyberlab_restore_check` bazasına bərpa edildi (`lessons=91`, `modules=16`, `challenges=91`).
  - **Yük testi (`tests/load/run_load_test.sh`):** ApacheBench (`ab`) ilə `/` → `136.88 req/s` (`0` xəta, p50=`123ms`, p95=`214ms`), `/login` → `521.34 req/s` (`0` xəta, p50=`17ms`, p95=`23ms`).
  - **Production / VPN TLS overlay:** `infra/compose/docker-compose.prod.yml` və `infra/nginx/tls.conf.example` əlavə edildi (defolt olaraq lokal `127.0.0.1:8080` saxlanılır).

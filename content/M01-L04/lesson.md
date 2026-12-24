---
code: M01-L04
slug: m01-l04-prosesler-ve-servisler
title: "Proseslər və servislər"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M01
module_slug: linux-fundamentals
module_title: "Linux"
module_position: 2
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M01-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Sistemə daxil olan zərərli proqram qalıcı olmaq (Persistence) üçün adətən arxa plan servisi (`systemd`), planlaşdırılmış tapşırıq (`cron` / `systemd timer`) və ya gizli proses işə salır. Blue Team mütəxəssisi prosesləri izləməyi (`ps`, `top`), nasaz servisi bərpa etməyi (`systemctl`, `journalctl`), zərərli prosesə siqnal göndərib dayandırmağı (`kill`) və `cron`/`timer` izlərini tapmağı bacarmalıdır.

### Gündəlik həyatdan bənzətmə (Analogy)

- **`ps`:** İş yerindəki əməkdaşların anlıq fotoşəklidir.
- **`top` / `htop`:** Canlı müşahidə kamerası — kimin nə qədər enerji (CPU/RAM) sərf etdiyini real vaxtda göstərir.
- **`systemd`:** Müəssisənin baş meneceri — hansı bölmənin nə vaxt açılacağını, düşsə yenidən qaldırılacağını idarə edir.
- **`cron` və `timer`:** Hər səhər saat 09:00-da zəng çalan zəngli saat (scheduler).

### Servis və Planlayıcı Diaqramı

```text
[PID 1: systemd]
   ├──> [Service Unit: nginx.service] ---> [Loglar: journald -> journalctl]
   ├──> [Timer Unit: backup.timer]    ---> [Tetikləyir: backup.service]
   └──> [cron daemon]                 ---> [/etc/crontab, /etc/cron.d/*, crontab -l]
```

<!-- section:subtopic-ps -->
## 1. `ps` (Proses Siyahısı)

`ps` aktiv proseslərin vəziyyətini, sahiblərini və komanda sətrini göstərir.

```bash
ps aux --sort=-%cpu | head -n 6
```
- `a`: Bütün istifadəçilərin terminal prosesləri.
- `u`: İstifadəçi (`USER`), `%CPU`, `%MEM` sütunlarını göstərən format.
- `x`: Terminalsız (daemon) prosesləri də göstərir.
- `--sort=-%cpu`: CPU istifadəsinə görə azalan sıra.

**Nümunə çıxış:**
```text
USER         PID %CPU %MEM    VSZ   RSS TTY      STAT START   TIME COMMAND
student       18  0.2  0.4  12400  3800 ?        S    12:00   0:00 python3 worker.py
```
**Praktik yoxlama:** `ps -ef --forest` ilə valideyn-övlad proses ağacına baxın.

<!-- section:subtopic-top -->
## 2. `top` (Canlı Resurs Monitorinqi)

`top` CPU, RAM, load average və aktiv prosesləri interaktiv (və ya skript üçün `-b` batch rejimində) göstərir.

```bash
top -b -n 1 | head -n 12
```
- `-b` (`--batch`): İnteraktiv TUI əvəzinə mətn çıxışı verir (log/skript üçün).
- `-n 1`: Yalnız 1 yeniləmə dövrü işləyib çıxır.

**Nümunə çıxış:**
```text
top - 12:02:10 up 15 min,  0 users,  load average: 0.08, 0.05, 0.01
Tasks:   4 total,   1 running,   3 sleeping,   0 stopped,   0 zombie
```
**Praktik yoxlama:** `top -b -n 1 -o %MEM` ilə yaddaşa görə sıralayın.

<!-- section:subtopic-signals -->
## 3. Siqnallar (`kill`, `SIGTERM`, `SIGKILL`, `SIGHUP`)

Linux-da proseslərə siqnal göndərməklə onları idarə etmək olar:
- `SIGTERM (15)`: Nəzakətli dayandırma (faylları bağlayıb çıxmağa icazə verir; `kill <PID>` default budur).
- `SIGKILL (9)`: Dərhal məcburi dayandırma (proses tərəfindən tutula bilməz: `kill -9 <PID>`).
- `SIGHUP (1)`: Konfiqurasiyanı yenidən oxuma (reload).

```bash
sleep 30 & SPID=$!; kill -SIGTERM "$SPID"; wait "$SPID" 2>/dev/null || echo "Proses dayandırıldı"
```
- `&`: Prosesi arxa planda (background) işə salır; `$!` son arxa plan prosesinin PID-sidir.
- `kill -SIGTERM`: Prosesə 15 nömrəli dayandırma siqnalı göndərir.

**Praktik yoxlama:** `kill -l` əmri ilə bütün sistem siqnallarının siyahısını görün.

<!-- section:subtopic-systemd -->
## 4. `systemd` (Servis İdarəçisi)

Müasir Linux-da `.service` faylları `/etc/systemd/system/` və `/lib/systemd/system/` qovluqlarında saxlanılır.

```bash
cat /lab/fixtures/broken_app.service
```
- `systemctl status ad.service`: Servisin cari vəziyyətini göstərir.
- `systemctl restart ad.service`: Servisi yenidən başladır.
- `systemctl enable --now ad.service`: Açılışda avtomatik işə salır (`enable`) və dərhal başladır (`--now`).

**Tipik unit bölmələri:** `[Unit]` (`After=network.target`), `[Service]` (`ExecStart=`, `User=`, `Restart=on-failure`), `[Install]` (`WantedBy=multi-user.target`).

<!-- section:subtopic-journalctl -->
## 5. `journalctl` (Systemd Loglarının Oxunması)

`journald` servislərin `stdout`/`stderr` və kernel loglarını strukturlaşdırılmış ikilik jurnalda saxlayır.

```text
journalctl -u ssh.service -n 50 --no-pager -p err
```
- `-u ssh.service`: Yalnız konkret servisə (`unit`) aid qeydləri seçir.
- `-n 50`: Son 50 sətri göstərir.
- `--no-pager`: Çıxışı `less` olmadan birbaşa terminala verir.
- `-p err`: Yalnız `err` (xəta) və daha kritik səviyyələri filtrləyir.

**Praktik yoxlama:** Xidmət konfiqurasiyasındakı səhvləri yoxlamaq üçün `ExecStart` yolunun mövcudluğunu təsdiqləyin.

<!-- section:subtopic-cron -->
## 6. `cron` (Dövri Tapşırıqlar)

`cron` təyin olunmuş vaxtlarda əmrləri avtomatik işə salır. Sintaksis: **`dəqiqə saat gün ay həftənin_günü əmr`**.
Məsələn: `*/5 * * * * /usr/local/bin/check.sh` (hər 5 dəqiqədən bir).
İzləmə yerləri: `/etc/crontab`, `/etc/cron.d/*`, `/var/spool/cron/crontabs/*`.

```bash
cat /lab/fixtures/crontab_dump.txt
```
**Praktik yoxlama:** `*/10 * * * *` ifadəsinin nə vaxt işlədiyini izah edin (hər 10 dəqiqədən bir).

<!-- section:subtopic-timer -->
## 7. `systemd timer` (Müasir Planlayıcı)

`systemd` mühitində `.timer` faylları `cron`-a alternativdir; `OnBootSec=`, `OnUnitActiveSec=`, `OnCalendar=` parametrləri ilə uyğun `.service` faylını işə salır və logları `journalctl` ilə izlənilir.

```text
systemctl list-timers --all
```
- `--all`: Aktiv olmayan və ya gözləmədə olan timer-ləri də göstərir.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`systemd` servisi `status=203/EXEC` verir:** `ExecStart=` daxilində göstərilən skript yolu yanlışdır, `chmod +x` verilməyib və ya shebang (`#!/bin/bash`) əskikdir.
2. **`cron` işləmir, əl ilə işləyir:** `cron` mühiti minimal `PATH`-a malikdir — skriptlərdə həmişə tam yol (`/usr/bin/python3`) yazın.
3. **Zombie proses (`Z`):** Övlad proses bitib, valideyni `wait()` çağırmayıb; valideyn prosesi restart/kill etmək lazımdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Hücumçular sistemi ələ keçirdikdən sonra `/etc/cron.d/`, istifadəçi `crontab -e`, və ya `/etc/systemd/system/` içində gizli persistence yaradır (məs. hər dəqiqə C2-yə qoşulan reverse shell və ya `/tmp/.hidden.sh`).
- **Aşkarlama (Blue Team):** `/etc/cron*`, `/var/spool/cron/`, `/etc/systemd/system/` qovluqlarında yeni/dəyişmiş faylları, `ps aux` ilə naməlum proses adlarını və `journalctl` loglarını izləmək.
- **Müdafiə (Hardening):** `systemd` unitlərində `User=nonroot`, `NoNewPrivileges=true`, `ProtectSystem=strict`, `PrivateTmp=true` tətbiq etmək; `cron.allow` ilə yalnız icazəli istifadəçilərə cron hüququ vermək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/broken_app.service` faylındakı nasazlığı (yanlış `ExecStart` yolu və təhlükəli `User=root` tənzimləməsini) düzəldib `/workspace/fixed_app.service` kimi yazın (`User=student`, `ExecStart=/usr/bin/python3 /workspace/app_worker.py`, `NoNewPrivileges=true`).
- **CTF:** `/lab/fixtures/crontab_dump.txt` faylında gizlənmiş şübhəli cron tapşırığını aşkarlayın və `/workspace/cron_audit.json` faylına `suspicious_line` və `suspicious_script` dəyərlərini yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `ps` və `top` prosesləri, `kill` siqnalları, `systemd`/`journalctl` servisləri və `cron`/`timer` planlı işləri idarə edir.
- Persistence axtarışında həmişə `cron` və `systemd` unitlərini yoxlayın.
- **Rəsmi mənbələr:** `systemd.service(5)`, `systemd.timer(5)`, `journalctl(1)`, `crontab(5)`, `signal(7)`.
- **Yoxlanma tarixi:** `2026-12-24`

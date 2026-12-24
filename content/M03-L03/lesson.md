---
code: M03-L03
slug: m03-l03-event-log
title: "Event Log"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M03
module_slug: windows-fundamentals
module_title: "Windows"
module_position: 4
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M03-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Windows Event Log** (`.evtx` faylları, `C:\Windows\System32\winevt\Logs\`) sistemdə baş verən autentifikasiya, proses icrası, hesab yaratma və servis quraşdırılması hadisələrinin rəsmi qara qutusudur. SOC analitiki brute-force-dan sonrakı uğurlu girişi (`4625 -> 4624`), proses icrasını (`4688`), yeni istifadəçi yaradılmasını (`4720`) və yeni servis quraşdırılmasını (`7045`) məhz Event ID-lər üzrə tapır.

### Gündəlik həyatdan bənzətmə (Analogy)

Event Log-u **təhlükəsizlik kamerası və turniket jurnalına** bənzədin:
- `4625`: Qapını səhv kartla döymək (Uğursuz giriş).
- `4624`: Kartın yaşıl yanması və içəri girmək (Uğurlu giriş).
- `4688`: İçəridə hansı alətin işə salınması (Proses yaranması).
- `4720`: Yeni işçi kartının çap olunması (Yeni istifadəçi).
- `7045`: Binaya yeni arxa qapı/avadanlıq quraşdırılması (Yeni servis).

### Event ID Korrelyasiya Diaqramı

```text
[4625 x15 (Uğursuz Login, IP: 10.77.0.5)] ---> [4624 (LogonType 10/3 Uğurlu Login)]
                                                       |
                                                       v
                                     [4688 (Yeni proses: powershell.exe)]
                                                       |
                                                       v
                                     [4720 (Yeni hesab) / 7045 (Yeni servis)]
```

<!-- section:subtopic-security-log -->
## 1. Security Log (`Security.evtx`)

Giriş cəhdləri, imtiyaz təyinatı, hesab idarəsi və proses auditi `Security` jurnalında saxlanır. Yalnız Administrator/SYSTEM oxuya bilər.

<!-- section:subtopic-system-log -->
## 2. System Log (`System.evtx`)

Əməliyyat sistemi sürücüləri, servislərin başlaması/dayanması və yeni servis quraşdırılması (`7045`) `System` jurnalında yazılır.

<!-- section:subtopic-4624 -->
## 3. Event ID `4624` (Uğurlu Giriş — Successful Logon)

Vacib sahələr: `TargetUserName`, `IpAddress` və **`LogonType`**:
- `2`: Interactive (lokal klaviatura/ekran)
- `3`: Network (SMB/Share/WinRM)
- `10`: RemoteInteractive (RDP)

<!-- section:subtopic-4625 -->
## 4. Event ID `4625` (Uğursuz Giriş — Failed Logon)

Brute-force və password spraying aşkarlamağın əsas mənbəyidir (`Status`/`SubStatus`: məs. `0xC000006A` = yanlış parol, `0xC0000064` = belə istifadəçi yoxdur).

<!-- section:subtopic-4688 -->
## 5. Event ID `4688` (Yeni Proses Yaradılması)

`NewProcessName`, `ParentProcessName` və `CommandLine` (audit siyasətində Command Line logging aktiv olduqda!) sahələrini göstərir.

<!-- section:subtopic-4720 -->
## 6. Event ID `4720` (İstifadəçi Hesabının Yaradılması)

Hücumçu sistemdə gizli lokal admin hesabı yaratdıqda (`net user backdoor ... /add`) `4720` və qrupa əlavədə `4732` yaranır.

<!-- section:subtopic-7045 -->
## 7. Event ID `7045` (`System` — Yeni Servis Quraşdırıldı)

PsExec, Cobalt Strike və ya zərərli servis persistence zamanı `ServiceName`, `ImagePath` və `AccountName` ilə qeydə düşür.

<!-- section:subtopic-audit-policy -->
## 8. Audit Siyasəti (`auditpol`)

Default Windows quraşdırılmasında `4688` (Process Creation) və `CommandLine` qeydiyyatı söndürülmüş ola bilər! Aktivləşdirmə:

```text
auditpol /set /subcategory:"Process Creation" /success:enable /failure:enable
```
- `auditpol /get /category:*`: Cari audit siyasətini yoxlayır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`4688` logu var, amma `CommandLine` boşdur:** GPO-da *Include command line in process creation events* aktiv edilməyib.
2. **Loglar bir neçə saata silinir:** `Security.evtx` maksimum ölçüsü (default ~20 MB) çox kiçikdir — ən azı 256–512 MB və mərkəzi SIEM forwarding qoyulmalıdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `wevtutil cl Security` ilə logları silməyə çalışmaq (Event ID `1102` yaradır!), EventLog servisini dayandırmaq.
- **Aşkarlama (Blue Team):** `4625` ardıcıllığından dərhal sonra eyni IP-dən `4624`, `1102` (Audit log cleared), `7045`-də `%TEMP%` və ya `cmd /c` olan `ImagePath`, `4720` + `4732` (Administrators qrupuna əlavə).
- **Müdafiə (Hardening):** `auditpol` baseline tətbiq etmək, `CommandLine` auditini açmaq, **WEF / Wazuh agent** ilə logları real vaxtda uzaq SIEM-ə göndərmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/evtx_events.json` faylındakı Windows Event Log qeydlərini analiz edib `4625`, `4624`, `4688`, `7045` hadisələrini qruplaşdırın.
- **CTF:** Çoxsaylı `4625` uğursuz girişlərindən sonra eyni mənbə IP-dən baş verən **uğurlu `4624` girişini** və ardınca icra olunan `4688` komandasındakı flagı tapıb `/workspace/evtx_audit.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `4624/4625` (Logon), `4688` (Process), `4720` (Account), `7045` (`System` Service) əsas Windows Event ID-lərdir.
- `auditpol` və `CommandLine` auditi olmadan görünürlük yarımçıq qalır.
- **Rəsmi mənbələr:** Microsoft Security Auditing Reference (`learn.microsoft.com/windows/security/threat-protection/auditing/`), `wevtutil`, `auditpol`.
- **Yoxlanma tarixi:** `2026-12-24`

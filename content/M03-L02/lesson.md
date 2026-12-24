---
code: M03-L02
slug: m03-l02-registry-servisler-prosesler
title: "Registry, servislər, proseslər"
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
  - M03-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Windows-da əməliyyat sisteminin və proqramların bütün konfiqurasiyası **Windows Registry** adlı iyerarxik verilənlər bazasında saxlanılır. Hücumçular sistem açıldıqda avtomatik işə düşmək (**Persistence**) üçün ən çox Registry **Run açarlarını**, **Windows Servislərini (`sc`)** və **Planlı Tapşırıqları (`schtasks`)** hədəfləyirlər. Blue Team analitiki isə Sysinternals (**Autoruns**, **Process Explorer**) ilə bu açılış nöqtələrini aşkarlayır.

### Gündəlik həyatdan bənzətmə (Analogy)

Registry-ni **evin elektrik lövhəsinə (paylayıcı şitə)** bənzədin: hər otağın açarı (`HKEY_LOCAL_MACHINE`), hər ailə üzvünün şəxsi xətti (`HKEY_CURRENT_USER`) və səhər avtomatik işə düşən cihazların (`Run` açarları) qeydi oradadır.

### Registry Hive və Persistence Diaqramı

```text
[Windows Registry]
   ├── HKLM (HKEY_LOCAL_MACHINE) -> Bütün sistem/servislər (Admin tələb edir)
   │     ├── SYSTEM\CurrentControlSet\Services\<Ad>  (Servislər, ImagePath)
   │     └── SOFTWARE\Microsoft\Windows\CurrentVersion\Run
   └── HKCU (HKEY_CURRENT_USER)  -> Cari istifadəçi (Adminsiz Persistence!)
         └── SOFTWARE\Microsoft\Windows\CurrentVersion\Run
```

<!-- section:subtopic-hive -->
## 1. Registry Hive-ları (`HKLM`, `HKCU`, `HKCR`, `HKU`, `HKCC`)

Əsas kök bölmələr (**Hives**):
- **`HKLM` (`HKEY_LOCAL_MACHINE`):** Bütün sistemə aid parametrlər (`SAM`, `SECURITY`, `SOFTWARE`, `SYSTEM` faylları `C:\Windows\System32\config` içindədir).
- **`HKCU` (`HKEY_CURRENT_USER`):** Yalnız cari istifadəçiyə aid parametrlər (`NTUSER.DAT`).
- **`HKU` (`HKEY_USERS`):** Sistemdəki bütün istifadəçi profilləri.

```text
reg query "HKLM\SOFTWARE\Microsoft\Windows\CurrentVersion\Run"
```
- `reg query`: Registry açarındakı dəyərləri əmr sətrindən oxuyur.

<!-- section:subtopic-run-keys -->
## 2. Run Açarları (`Run` / `RunOnce`)

İstifadəçi sistemə daxil olduqda avtomatik işə düşən proqramlar `Run` (hər girişdə) və `RunOnce` (yalnız bir dəfə işləyib silinir) açarlarında saxlanır. `HKCU\...\Run` admin hüququ olmadan yazıla bildiyi üçün malware tərəfindən çox istifadə olunur.

<!-- section:subtopic-sc -->
## 3. Windows Servisləri (`sc.exe`)

Servislər arxa planda (çox vaxt `LocalSystem` ilə) işləyən proqramlardır. Konfiqurasiyası `HKLM\SYSTEM\CurrentControlSet\Services\<ServisAdı>` açarında saxlanır.

```text
sc queryex type= service state= all
sc qc Spooler
```
- `sc queryex`: Aktiv/dayanmış servisləri PID-ləri ilə göstərir.
- `sc qc <ad>`: Servisin `BINARY_PATH_NAME` (icra yolu) və `SERVICE_START_NAME` (hansı hesabla işlədiyi) məlumatını göstərir.

<!-- section:subtopic-taskmgr -->
## 4. Task Manager və `tasklist`

Qrafik **Task Manager** (və CLI `tasklist /v` / `wmic process list full`) aktiv prosesləri, PID/PPID-ləri və CPU/RAM istifadəsini göstərir. Diqqət: `svchost.exe` normalda yalnız `services.exe` övladı kimi `C:\Windows\System32\`-dən işə düşməlidir!

<!-- section:subtopic-sysinternals -->
## 5. Sysinternals (`Autoruns`, `Process Explorer`, `Procmon`)

Microsoft **Sysinternals** paketi Windows analizinin qızıl standartıdır:
- **Autoruns (`autorunsc.exe`):** Registry Run, Servislər, Scheduled Tasks, WMI və DLL axtarışlarını vahid siyahıda göstərir və rəqəmsal imzası olmayanları (`Verified`) fərqləndirir.
- **Process Explorer:** Rəng kodlu valideyn-övlad proses ağacı, yüklənmiş DLL-lər, VirusTotal/hash yoxlaması.

<!-- section:subtopic-tasks -->
## 6. Planlı Tapşırıqlar (Scheduled Tasks — `schtasks`)

`schtasks` müəyyən vaxtda və ya hadisədə (məs. `ONLOGON`, `ONSTART`) işə düşən tapşırıqları idarə edir (`C:\Windows\System32\Tasks\`).

```text
schtasks /query /fo LIST /v
```
- `/query`: Mövcud tapşırıqları siyahılayır.
- `/fo LIST /v`: Detallı siyahı formatı (`Task To Run`, `Run As User`).

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Task Manager-də hər şey normal görünür, amma malware yenə qayıdır:** Yalnız prosesi öldürmək kifayət deyil — `Autoruns` ilə `Run`, `Scheduled Tasks` və `Services` açılış nöqtələrini təmizləmək lazımdır.
2. **İki `svchost.exe` fərqli qovluqdadır:** `C:\Users\...\svchost.exe` saxtadır (masquerading); əsl `svchost.exe` `System32`-də olur.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `HKCU\...\Run`-da persistence, `Unquoted Service Path` və ya zəif servis icazələri ilə `sc config` üzərindən `SYSTEM` privesc, `C:\ProgramData` içindən işə düşən Scheduled Task.
- **Aşkarlama (Blue Team):** `Autoruns` ilə imzasız (`Not Verified`) açılış girişlərini, Sysmon Event ID 13 (`RegistryEvent`), Event ID 7045 (yeni servis) və Event ID 4698 (yeni scheduled task) loglarını izləmək.
- **Müdafiə (Hardening):** Standart istifadəçilərdə servis/HKLM yazma hüquqlarını bağlamaq, **AppLocker / WDAC** ilə `%APPDATA%` və `%TEMP%`-dən icranı bloklamaq, Registry auditing aktivləşdirmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/autoruns_export.json` və `/lab/fixtures/registry_export.reg` fayllarını analiz edərək legitim (imzalı `Microsoft`) və şübhəli (imzasız `%TEMP%`/`AppData`) açılış nöqtələrini ayırın.
- **CTF:** Registry export faylındakı şübhəli `Run` açarının adını, icra yolunu və kodlanmış flagı tapıb `/workspace/registry_audit.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Registry (`HKLM`, `HKCU`), Servislər (`sc`) və Scheduled Tasks (`schtasks`) Windows-da əsas persistence nöqtələridir.
- Sysinternals **Autoruns** və **Process Explorer** imzasız və saxta prosesləri aşkarlamağın əsas alətləridir.
- **Rəsmi mənbələr:** Microsoft Sysinternals Docs (`learn.microsoft.com/sysinternals`), `sc.exe` & `reg.exe` Reference.
- **Yoxlanma tarixi:** `2026-12-24`

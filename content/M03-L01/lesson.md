---
code: M03-L01
slug: m03-l01-windows-arxitekturasi
title: "Windows arxitekturası"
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
  - M02-L08
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Korporativ şəbəkələrin böyük əksəriyyəti Windows iş stansiyaları və serverlər üzərində qurulur. Windows-un **Kernel və User Mode** ayrımını, **NTFS** fayl sisteminin icazə modelini, gizli məlumat saxlayan **ADS (Alternate Data Streams)** mexanizmini, **UAC (User Account Control)** və **SID (Security Identifier)** kimliklərini bilmədən nə Blue Team analizi, nə də Red Team əməliyyatı aparmaq mümkündür.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Kernel Mode (Ring 0) vs User Mode (Ring 3):** Bankın xəzinə otağı (Kernel) və müştəri zalı (User Mode) kimidir. Müştərilər (brauzer, Word) birbaşa kassaya girə bilməz — yalnız rəsmi pəncərədən (`ntdll.dll -> syscall`) müraciət edirlər.
- **ADS (Alternate Data Streams):** Bir kitabın üz qabığında adi mətn (`report.txt`) görünsə də, səhifələrin arasında gizli qeyd vərəqinin (`report.txt:secret`) olmasıdır.

### Windows Arxitektura Diaqramı

```text
[User Mode (Ring 3)]
  Tətbiq -> Win32 API (kernel32.dll) -> Native API (ntdll.dll)
                                              | (syscall)
----------------------------------------------+--------------
[Kernel Mode (Ring 0)]                        v
  [ntoskrnl.exe (Executive, Security Reference Monitor)]
  [HAL (Hardware Abstraction Layer)] ---> [NTFS / Disk / Hardware]
```

<!-- section:subtopic-modes -->
## 1. Kernel və User Mode

- **User Mode (Ring 3):** Tətbiqlər (`explorer.exe`, `powershell.exe`) ayrıca virtual ünvan fəzasında işləyir; çöksə yalnız həmin proses bağlanır.
- **Kernel Mode (Ring 0):** `ntoskrnl.exe` və driver-lər (`.sys`) bütün yaddaşa və aparata birbaşa çıxır; burada səhv **BSOD (Blue Screen of Death)** yaradır.

<!-- section:subtopic-ntfs -->
## 2. NTFS (New Technology File System)

**NTFS** Windows-un əsas fayl sistemidir: **MFT (Master File Table)**, jurnal (`$LogFile`), fayl səviyyəli şifrələmə (**EFS**), sıxışdırma və incə ACL (DACL/SACL) dəstəkləyir.

<!-- section:subtopic-permissions -->
## 3. NTFS İcazələri (`icacls`)

NTFS icazələri `DACL` (Discretionary ACL) üzərində qurulur: `Full Control (F)`, `Modify (M)`, `Read & Execute (RX)`, `Read (R)`, `Write (W)`. İcazələr valideyn qovluqdan miras alına bilər (`I`), lakin **`Deny` qaydası həmişə `Allow`-dan üstündür!**

```text
icacls C:\Labs\secret.txt /inheritance:r /grant:r "S-1-5-21-...-1001:(R)"
```
- `/inheritance:r`: Valideyn qovluqdan gələn bütün miras icazələri silir.
- `/grant:r`: İstifadəçiyə köhnə icazələri əvəz edərək yalnız `R` (Oxuma) hüququ verir.

<!-- section:subtopic-ads -->
## 4. ADS (Alternate Data Streams)

NTFS-də bir fayl birdən çox məlumat axınına (`file.txt:stream_name`) sahib ola bilər. Brauzerlər internetdən endirilən fayllara `Zone.Identifier` ADS əlavə edir (`ZoneId=3` -> İnternetdən gəlib!). Hücumçular isə fayl ölçüsünü dəyişmədən (`dir`-də `0` və ya əsas ölçü görünür) ADS içində payload gizlədə bilərlər.

```text
Get-Item -Path C:\Labs\note.txt -Stream *
Get-Content -Path C:\Labs\note.txt -Stream hidden
```
- `-Stream *`: Fayla bağlı bütün ADS axınlarını siyahılayır.

<!-- section:subtopic-uac -->
## 5. UAC (User Account Control)

**UAC** Administrator qrupuna daxil olan istifadəçinin belə gündəlik işlərdə **Medium Integrity** (məhdud) tokenlə işləməsini, yalnız lazım olanda razılıq pəncərəsi ilə **High Integrity** tokenə keçməsini təmin edir.

<!-- section:subtopic-sid -->
## 6. SID (Security Identifier)

Windows istifadəçi və qrupları adla deyil, unikal **SID** ilə tanıyır:
- `S-1-5-18`: `NT AUTHORITY\SYSTEM`
- `S-1-5-32-544`: `BUILTIN\Administrators`
- `S-1-5-21-<Domain>-500`: Built-in `Administrator`
- `S-1-5-21-<Domain>-1001+`: Adi istifadəçilər (RID >= 1000).

```bash
python3 /lab/fixtures/ntfs_sim.py --list
```

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **İstifadəçi `Allow` qrupundadır, amma fayla girə bilmir:** Başqa bir qrupda açıq `Deny` qaydası var (`Deny` həmişə qalib gəlir).
2. **`dir` faylı 15 bayt göstərir, amma içində zərərli skript işləyir:** Faylda gizli **ADS** axını var (`dir /r` və ya `Get-Item -Stream *` ilə yoxlayın).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Payload-ı ADS axınında gizlətmək (`type evil.exe > readme.txt:hidden.exe`), **UAC Bypass** texnikaları (`fodhelper.exe` / `eventvwr.exe` auto-elevate), zəif NTFS icazəli qovluqlara (`C:\ProgramData\...`) DLL atmaq.
- **Aşkarlama (Blue Team):** Sysmon Event ID 15 (`FileCreateStreamHash`) ilə yeni ADS axınlarını izləmək; `icacls` ilə həssas qovluqlarda `Everyone:(F)` və ya `Users:(W)` icazələrini audit etmək.
- **Müdafiə (Hardening):** UAC səviyyəsini **Always Notify** qoymaq, xidmətlər üçün minimum NTFS icazələri (`/inheritance:r`), istifadəçilərə standart (Administrator olmayan) hesab vermək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/ntfs_meta.json` simulyatorunda NTFS ACL qaydalarını yoxlayın (`Deny > Allow`) və `S-1-5-18` (SYSTEM) vs `RID 1001` hüquqlarını ayırd edin.
- **CTF:** `/lab/fixtures/ads_volume.json` NTFS axın cədvəlində adi faylın arxasında gizlədilmiş **ADS (`:hidden_stream`)** içindəki flagı tapıb `/workspace/win_arch_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Kernel (Ring 0) vs User Mode (Ring 3), NTFS DACL (`Deny > Allow`), ADS (`file:stream`), UAC Integrity Levels və SID (`S-1-5-18`, `-500`).
- **Rəsmi mənbələr:** Microsoft Learn: Windows Internals, `icacls`, Access Control Lists, Security Identifiers (SIDs).
- **Yoxlanma tarixi:** `2026-12-24`

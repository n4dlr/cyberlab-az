---
code: M03-L04
slug: m03-l04-powershell
title: "PowerShell"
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
  - M03-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**PowerShell** .NET üzərində qurulmuş obyekt-yönümlü skript mühitidir. Mətn ötürən Bash-dan fərqli olaraq PowerShell pipe (`|`) üzərindən **tam .NET obyektləri** ötürür. Adminlər sistem auditi və avtomatlaşdırma üçün PowerShell işlədir, hücumçular isə yaddaşda skript icrası (`-EncodedCommand`, `IEX`) üçün istifadə edir. Blue Team üçün **ScriptBlock Logging (Event ID 4104)** və **AMSI** obfuskasiya olunmuş skriptləri açmağın əsas yoludur.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Bash Pipeline:** Məktubun mətnini kəsib qayçı-yapışqanla (`grep/awk`) ötürməkdir.
- **PowerShell Pipeline:** İçində hazır cədvəl xanaları (xassələr və metodlar) olan rəqəmsal Excel kartını ötürməkdir (`Get-Process | Where-Object CPU -gt 10`).

### PowerShell Obyekt Pipeline və Telemetriya Diaqramı

```text
[Get-WinEvent] ===(.NET Obyektləri)===> [Where-Object] ===> [Select-Object]
       |
       +--> [AMSI Skan] ---> [ScriptBlock Logging: Event ID 4104]
```

<!-- section:subtopic-cmdlet -->
## 1. Cmdlet Quruluşu (`Verb-Noun`)

PowerShell əmrləri standart **Feil-İsim** qaydasında yazılır: `Get-Process`, `Get-Service`, `Get-ChildItem`, `Set-ExecutionPolicy`, `Select-String`.

```text
Get-Service | Where-Object { $_.Status -eq 'Running' } | Select-Object Name, DisplayName
```
- `$_`: Pipeline-dan gələn cari obyekti təmsil edir.

<!-- section:subtopic-pipeline -->
## 2. Pipeline Obyektləri

Hər obyektin xassələri (`Properties`) və metodları (`Methods`) var; onları `Get-Member` (`gm`) ilə görmək olur: `Get-Process | Get-Member`.

<!-- section:subtopic-modules -->
## 3. Modullar (`Import-Module`, `Get-Module`)

`ActiveDirectory`, `PowerView` və ya `PSSecurity` kimi funksiyalar modullarda saxlanır (`$env:PSModulePath`).

<!-- section:subtopic-execpolicy -->
## 4. Execution Policy (`Restricted`, `RemoteSigned`, `Bypass`)

**Diqqət:** `ExecutionPolicy` **təhlükəsizlik sərhədi (Security Boundary) DEYİL!** O, yalnız istifadəçinin təsadüfən `.ps1` faylı açmasının qarşısını alır; `powershell -ExecutionPolicy Bypass -File script.ps1` və ya `-EncodedCommand` ilə asanlıqla keçilir.

<!-- section:subtopic-remoting -->
## 5. PowerShell Remoting (`WinRM`)

**WinRM** TCP `5985` (HTTP) və `5986` (HTTPS) portları üzərindən uzaq PowerShell icrası (`Enter-PSSession`, `Invoke-Command`) verir. Yalnız idarəetmə VLAN-dan və HTTPS/Kerberos ilə icazə verilməlidir.

<!-- section:subtopic-scriptblock -->
## 6. ScriptBlock Logging (`Event ID 4104`)

Hücumçu `-EncodedCommand` (UTF-16LE Base64!) işlətsə belə, **ScriptBlock Logging (Event ID 4104)** icra olunan əsl deşifrə edilmiş skript blokunu loglayır!

```bash
python3 -c "import base64; s='Write-Host Hello'; enc=base64.b64encode(s.encode('utf-16-le')).decode(); print(enc)"
```
- `utf-16-le`: PowerShell `-EncodedCommand` həmişə **UTF-16 Little Endian** Base64 gözləyir (adi UTF-8 deyil!).

**Nümunə çıxış:** `VwByAGkAdABlAC0ASABvAHMAdAAgAEgAZQBsAGwAbwA=`

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`base64 -d` ilə açdıqda hər hərfin arasında `\x00` (boş bayt) çıxır:** PowerShell UTF-16LE istifadə edir; Python-da `.decode('utf-16-le')` yazmalısınız.
2. **`ExecutionPolicy` skripti bloklayır, amma admin onu təhlükəsizlik qalxanı sanır:** Əsl icra məhdudiyyəti üçün **Constrained Language Mode** + **WDAC / AppLocker** lazımdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `powershell -NoP -NonI -W Hidden -Enc <UTF16LE_Base64>`, AMSI bypass cəhdləri, `Invoke-Expression (IEX)` ilə faylsız (fileless) icra.
- **Aşkarlama (Blue Team):** Event ID `4104` (ScriptBlock Logging), `4688`-də `-enc` / `-EncodedCommand` / `IEX` / `DownloadString` açar sözləri, `5985` WinRM bağlantıları.
- **Müdafiə (Hardening):** **ScriptBlock Logging (4104)** + **Module Logging (4103)** aktivləşdirmək, **Constrained Language Mode** tətbiq etmək, AMSI aktiv saxlamaq, WinRM-i firewall ilə məhdudlaşdırmaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/ps_audit.ps1` üçün sadə audit skripti şablonu hazırlayın (`Get-Process`, `Get-Service`, `Get-WinEvent -Id 4104` sorğuları ilə).
- **CTF:** `/lab/fixtures/ps_4104_obfuscated.json` Event ID 4104 logunda Base64 (UTF-16LE) ilə obfuskasiya olunmuş əmri deşifrə edib flagı `/workspace/ps_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- PowerShell `.NET` obyektləri üzərində işləyir; `ExecutionPolicy` bypass edilə bildiyi üçün **Constrained Language Mode + WDAC** lazımdır.
- `-EncodedCommand` UTF-16LE Base64 işlədir; `Event ID 4104` de-obfuskasiya olunmuş mətni tutur.
- **Rəsmi mənbələr:** Microsoft PowerShell Docs (`about_Execution_Policies`, `about_Logging_Windows`), MITRE ATT&CK T1059.001.
- **Yoxlanma tarixi:** `2026-12-24`

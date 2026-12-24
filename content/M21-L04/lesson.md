---
code: M21-L04
slug: m21-l04-csrf-ve-ssrf
title: "CSRF və SSRF"
track_slug: red-team-offense
track_title: "Red Team və Etik Həkinq (Pentest, Veb, AD)"
track_position: 3
module_code: M21
module_slug: web-security
module_title: "Veb hücumları və müdafiəsi"
module_position: 13
phase: 4
difficulty: 4
est_minutes: 60
version: 1
status: published
prerequisites:
  - M21-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**CSRF və SSRF** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
CSRF: Victim Browser -> Forged POST (fix: CSRF Token + SameSite) | SSRF: Server -> Internal URL (fix: Allowlist)
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### token

**token** — `CSRF və SSRF` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `token` əlamətini yoxlayın.

### SameSite

**SameSite** — `CSRF və SSRF` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `SameSite` əlamətini yoxlayın.

### daxili servis

**daxili servis** — `CSRF və SSRF` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `daxili servis` əlamətini yoxlayın.

### allowlist

**allowlist** — `CSRF və SSRF` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `allowlist` əlamətini yoxlayın.

### metadata qorunması

**metadata qorunması** — `CSRF və SSRF` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `metadata qorunması` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.exposure=="internal_only" and .allowlist==false) | .url' /lab/fixtures/endpoints.json
```

**Nümunə çıxış:**
```text
http://127.0.0.1:9001/meta
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** İzolyasiyalı daxili servis
- **CTF:** Daxili lab endpointinə çat
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `CSRF və SSRF` üzrə token, SameSite, daxili servis, allowlist mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP SSRF Prevention Cheat Sheet
- OWASP CSRF Cheat Sheet

---
code: M21-L06
slug: m21-l06-autentifikasiya-zeiflikleri
title: "Autentifikasiya zəiflikləri"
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
  - M21-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Autentifikasiya zəiflikləri** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
Password Reset: Weak/Predictable Token -> Account Takeover | Fix: CSPRNG + TTL + Single-Use
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### enumeration

**enumeration** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `enumeration` əlamətini yoxlayın.

### rate limit

**rate limit** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `rate limit` əlamətini yoxlayın.

### reset token

**reset token** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `reset token` əlamətini yoxlayın.

### session fixation

**session fixation** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `session fixation` əlamətini yoxlayın.

### JWT

**JWT** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `JWT` əlamətini yoxlayın.

### OAuth səhvləri

**OAuth səhvləri** — `Autentifikasiya zəiflikləri` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `OAuth səhvləri` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.single_use==false) | .flow' /lab/fixtures/auth_flows.json
```

**Nümunə çıxış:**
```text
legacy_reset_v1
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Zəif giriş sistemini düzəlt
- **CTF:** Reset məntiq səhvini tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Autentifikasiya zəiflikləri` üzrə enumeration, rate limit, reset token, session fixation mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP Authentication Cheat Sheet

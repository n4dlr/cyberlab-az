---
code: M20-L02
slug: m20-l02-osint
title: "OSINT"
track_slug: red-team-offense
track_title: "Red Team və Etik Həkinq (Pentest, Veb, AD)"
track_position: 3
module_code: M20
module_slug: recon-enumeration
module_title: "Kəşfiyyat və enumeration"
module_position: 12
phase: 4
difficulty: 4
est_minutes: 60
version: 1
status: published
prerequisites:
  - M20-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**OSINT** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
Public Sources (WHOIS/CT/Metadata) -> Passive Recon -> Attack Surface Inventory
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### domain

**domain** — `OSINT` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `domain` əlamətini yoxlayın.

### WHOIS

**WHOIS** — `OSINT` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `WHOIS` əlamətini yoxlayın.

### sertifikat şəffaflığı

**sertifikat şəffaflığı** — `OSINT` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `sertifikat şəffaflığı` əlamətini yoxlayın.

### metadata

**metadata** — `OSINT` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `metadata` əlamətini yoxlayın.

### açıq sirlər

**açıq sirlər** — `OSINT` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `açıq sirlər` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.author_hint' /lab/fixtures/doc_meta.json
```

**Nümunə çıxış:**
```text
internal-git-ci-01
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Uydurma şirkət datasında OSINT
- **CTF:** Metadata-dan flag
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `OSINT` üzrə domain, WHOIS, sertifikat şəffaflığı, metadata mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP Amass
- Certificate Transparency (RFC 6962)

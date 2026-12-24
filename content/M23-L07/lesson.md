---
code: M23-L07
slug: m23-l07-sosial-muhendislik
title: "Sosial mühəndislik"
track_slug: red-team-offense
track_title: "Red Team və Etik Həkinq (Pentest, Veb, AD)"
track_position: 3
module_code: M23
module_slug: ad-pivot-advanced
module_title: "AD, pivot, irəli mövzular"
module_position: 15
phase: 4
difficulty: 4
est_minutes: 60
version: 1
status: published
prerequisites:
  - M23-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Sosial mühəndislik** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
Urgency + Authority + Mismatched Domain + Suspicious Link -> Report Immediately (No Click!)
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### phishing psixologiyası

**phishing psixologiyası** — `Sosial mühəndislik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `phishing psixologiyası` əlamətini yoxlayın.

### pretexting

**pretexting** — `Sosial mühəndislik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `pretexting` əlamətini yoxlayın.

### maarifləndirmə

**maarifləndirmə** — `Sosial mühəndislik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `maarifləndirmə` əlamətini yoxlayın.

### etik sərhəd

**etik sərhəd** — `Sosial mühəndislik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `etik sərhəd` əlamətini yoxlayın.

### hesabat

**hesabat** — `Sosial mühəndislik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `hesabat` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.indicator=="domain_mismatch") | .id' /lab/fixtures/se_cases.json
```

**Nümunə çıxış:**
```text
MSG-309
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Phishing tanıma simulyatoru
- **CTF:** Saxta mesaj əlamətlərini tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Sosial mühəndislik` üzrə phishing psixologiyası, pretexting, maarifləndirmə, etik sərhəd mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- NIST Phish Scale
- CISA Phishing Guidance

---
code: M23-L05
slug: m23-l05-mobil-tehlukesizlik
title: "Mobil təhlükəsizlik"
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
  - M23-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Mobil təhlükəsizlik** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
APK -> AndroidManifest.xml + classes.dex + res/ -> Check debuggable, cleartextTraffic, hardcoded keys
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### APK strukturu

**APK strukturu** — `Mobil təhlükəsizlik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `APK strukturu` əlamətini yoxlayın.

### MASVS

**MASVS** — `Mobil təhlükəsizlik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `MASVS` əlamətini yoxlayın.

### storage

**storage** — `Mobil təhlükəsizlik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `storage` əlamətini yoxlayın.

### TLS

**TLS** — `Mobil təhlükəsizlik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `TLS` əlamətini yoxlayın.

### reverse

**reverse** — `Mobil təhlükəsizlik` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `reverse` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.hardcoded_endpoint' /lab/fixtures/apk_manifest_sim.json
```

**Nümunə çıxış:**
```text
https://staging-api.lab.invalid/v1
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Qəsdən zəif APK analizi
- **CTF:** APK-dan sirr
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Mobil təhlükəsizlik` üzrə APK strukturu, MASVS, storage, TLS mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP MASVS v2.1

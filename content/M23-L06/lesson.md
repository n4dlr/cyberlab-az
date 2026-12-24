---
code: M23-L06
slug: m23-l06-cloud-hucum-ve-mudafie
title: "Cloud hücum və müdafiə"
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
  - M23-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Cloud hücum və müdafiə** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
IAM Policy Review -> Action:"*" Resource:"*" -> Over-Privileged! -> Fix: Least Privilege
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### IAM səhvləri

**IAM səhvləri** — `Cloud hücum və müdafiə` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `IAM səhvləri` əlamətini yoxlayın.

### açıq storage

**açıq storage** — `Cloud hücum və müdafiə` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `açıq storage` əlamətini yoxlayın.

### sirlər

**sirlər** — `Cloud hücum və müdafiə` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `sirlər` əlamətini yoxlayın.

### audit log

**audit log** — `Cloud hücum və müdafiə` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `audit log` əlamətini yoxlayın.

### least privilege

**least privilege** — `Cloud hücum və müdafiə` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `least privilege` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.action=="*" and .resource=="*") | .role' /lab/fixtures/iam_policies.json
```

**Nümunə çıxış:**
```text
dev-ci-overpriv-role
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Lokal cloud emulyator
- **CTF:** Həddindən artıq icazəni tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Cloud hücum və müdafiə` üzrə IAM səhvləri, açıq storage, sirlər, audit log mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- AWS IAM Best Practices
- OWASP Cloud Security

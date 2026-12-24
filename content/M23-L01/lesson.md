---
code: M23-L01
slug: m23-l01-ad-enumeration
title: "AD enumeration"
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
  - M22-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**AD enumeration** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
User -> MemberOf -> GenericAll -> TargetGroup -> Domain Admins (Audit ACL Graph!)
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### LDAP

**LDAP** — `AD enumeration` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `LDAP` əlamətini yoxlayın.

### BloodHound

**BloodHound** — `AD enumeration` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `BloodHound` əlamətini yoxlayın.

### SPN

**SPN** — `AD enumeration` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `SPN` əlamətini yoxlayın.

### ACL

**ACL** — `AD enumeration` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `ACL` əlamətini yoxlayın.

### qrup yolları

**qrup yolları** — `AD enumeration` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `qrup yolları` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.edges[] | select(.rel=="GenericAll" and .dst=="DomainAdmins") | .src' /lab/fixtures/ad_graph.json
```

**Nümunə çıxış:**
```text
SVC_HELPDESK
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Lab domain qrafı
- **CTF:** Domain adminə gedən yolu tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `AD enumeration` üzrə LDAP, BloodHound, SPN, ACL mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- BloodHound CE Docs
- Microsoft AD ACL Docs

---
code: M23-L03
slug: m23-l03-lateral-movement-ve-pivot
title: "Lateral movement və pivot"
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
  - M23-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Lateral movement və pivot** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
Zone A (DMZ) -> [Pivot Host] -> Zone B (App) -> Zone C (Internal Vault) | Fix: Micro-segmentation
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### tunel

**tunel** — `Lateral movement və pivot` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `tunel` əlamətini yoxlayın.

### port forwarding

**port forwarding** — `Lateral movement və pivot` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `port forwarding` əlamətini yoxlayın.

### SOCKS

**SOCKS** — `Lateral movement və pivot` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `SOCKS` əlamətini yoxlayın.

### WinRM

**WinRM** — `Lateral movement və pivot` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `WinRM` əlamətini yoxlayın.

### seqmentasiya

**seqmentasiya** — `Lateral movement və pivot` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `seqmentasiya` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.zone=="C") | .host' /lab/fixtures/topology.json
```

**Nümunə çıxış:**
```text
vault-core-01
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Üç seqmentli lab
- **CTF:** Ən daxili hostdan flag
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Lateral movement və pivot` üzrə tunel, port forwarding, SOCKS, WinRM mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OpenSSH Port Forwarding man page

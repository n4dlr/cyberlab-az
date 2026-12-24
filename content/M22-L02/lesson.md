---
code: M22-L02
slug: m22-l02-parol-tehlukesizliyi
title: "Parol təhlükəsizliyi"
track_slug: red-team-offense
track_title: "Red Team və Etik Həkinq (Pentest, Veb, AD)"
track_position: 3
module_code: M22
module_slug: system-network-attacks
module_title: "Sistem və şəbəkə hücumları"
module_position: 14
phase: 4
difficulty: 4
est_minutes: 60
version: 1
status: published
prerequisites:
  - M22-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Parol təhlükəsizliyi** etik həkinq və təhlükəsizlik auditində zəiflikləri sistemli şəkildə aşkarlayıb sübutla sənədləşdirmək və təhlükəsiz düzəliş (remediation) vermək üçün istifadə olunur.

### Gündəlik həyatdan bənzətmə (Analogy)

Bunu **binanın təhlükəsizlik inspeksiyasına** bənzədin: məqsəd qapını qırmaq deyil, icazəli yoxlama ilə zəif kilidi tapmaq, hesabatda göstərmək və daha güclü kilidlə əvəz etməyi tövsiyə etməkdir.

### İş Axını Diaqramı

```text
Weak Hash (MD5/SHA1) -> Dictionary Attack -> Match | Defense: Argon2id + MFA + Lockout
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### Hashcat

**Hashcat** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `Hashcat` əlamətini yoxlayın.

### John

**John** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `John` əlamətini yoxlayın.

### wordlist

**wordlist** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `wordlist` əlamətini yoxlayın.

### rules

**rules** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `rules` əlamətini yoxlayın.

### spraying

**spraying** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `spraying` əlamətini yoxlayın.

### lockout

**lockout** — `Parol təhlükəsizliyi` mövzusunda peşəkar pentest və müdafiə yoxlamasının vacib hissəsidir. Yalnız icazəli və izolyasiyalı lab daxilində tətbiq edilir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı süni dataset üzərində `lockout` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
python3 -c "import hashlib; h=open('/lab/fixtures/target.sha256').read().strip(); print([w.strip() for w in open('/lab/fixtures/wordlist.txt') if hashlib.sha256(w.strip().encode()).hexdigest()==h][0])"
```

**Nümunə çıxış:**
```text
cyberlab2026
```

<!-- section:security -->
## Etik Sərhəd, Aşkarlama və Müdafiə

- **Etik qayda:** Yalnız yazılı icazəli (RoE) və izolyasiyalı laboratoriya hədəfləri üzərində işləyin.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi loglama, WAF, IDS və audit qeydləri ilə tutun.
- **Müdafiə (Hardening):** Least privilege, parametrli sorğu, güclü şifrləmə və vaxtında patch tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Süni hashları sındır
- **CTF:** Arxiv parolunu tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteynerdə `/lab/fixtures/` məlumatlarını analiz edib nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Parol təhlükəsizliyi` üzrə Hashcat, John, wordlist, rules mövzuları praktik şəkildə yoxlanıldı.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP Password Storage Cheat Sheet
- Hashcat Wiki

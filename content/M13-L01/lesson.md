---
code: M13-L01
slug: m13-l01-statik-analiz
title: "Statik analiz"
track_slug: blue-team-ctf
track_title: "Blue Team və Müdafiə (SOC, Forensika, IR)"
track_position: 2
module_code: M13
module_slug: malware-intel-hunting
module_title: "Malware analizi, intel, hunting"
module_position: 10
phase: 3
difficulty: 3
est_minutes: 55
version: 1
status: published
prerequisites:
  - M12-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Statik analiz** müdafiə komandalarının (Blue Team) real insidentləri vaxtında aşkarlamaq, araşdırmaq və zərərsizləşdirmək üçün istifadə etdiyi əsas praktik bacarıqdır. Bu dərsdə həm nəzəri mexanizmi, həm də izolyasiyalı laboratoriyada real əmr çıxışları ilə yoxlamanı öyrənəcəksiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

Bu mövzunu **təhlükəsizlik kamerası mərkəzinə** bənzədin: sadəcə qeyd aparmaq kifayət deyil — vacib hadisəni səs-küydən ayırmaq, ardıcıllığı qurmaq və düzgün reaksiyanı dərhal vermək əsasdır.

### Memarlıq və İş Axını Diaqramı

```text
Sample (NO EXECUTION) -> sha256sum -> file -> strings -> imports -> entropy check -> IOC
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### hash

**hash** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `hash` əlamətini yoxlayın.

### strings

**strings** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `strings` əlamətini yoxlayın.

### PE və ELF

**PE və ELF** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `PE və ELF` əlamətini yoxlayın.

### import

**import** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `import` əlamətini yoxlayın.

### entropy

**entropy** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `entropy` əlamətini yoxlayın.

### packing

**packing** — `Statik analiz` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `packing` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
strings /lab/fixtures/benign_sim.bin | grep 'CFG_KEY='
```

**Nümunə çıxış:**
```text
CFG_KEY=alpha_telemetry_77
```

**Tipik səhvlər və nasazlıq axtarışı (Troubleshooting):**
- Səhv fayl yoluna baxmaq: həmişə `/lab/fixtures/` qovluğunun tərkibini `ls -la /lab/fixtures` ilə yoxlayın.
- Vaxt zonası (UTC vs yerli vaxt) fərqinə diqqət yetirin.
- JSON/log sahələrinin adını `jq` və ya `head` ilə öncədən təsdiqləyin.

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə Baxışı

- **Hücum (Red Team):** Hücumçular izlərini gizlətmək, logları silmək və ya normal proseslərin arxasında pərdələnmək üçün bu qatdakı boşluqlardan istifadə edir.
- **Aşkarlama (Blue Team):** Anomaliyaları mərkəzi log toplama, qayda (Sigma/YARA/Suricata) və davranış korrelyasiyası ilə aşkarlayın.
- **Müdafiə (Hardening):** Minimum icazə (least privilege), dəyişməz (immutable) log saxlama və dövri yoxlama tətbiq edin.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** EICAR və zərərsiz binar analizi
- **CTF:** Binardan konfiqurasiya sətri çıxar
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteyneri açıb `/lab/fixtures/` fayllarını araşdırın və nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Statik analiz` mövzusunda hash, strings, PE və ELF, import kimi anlayışların praktik tətbiqi öyrənildi.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- EICAR Test File Specification

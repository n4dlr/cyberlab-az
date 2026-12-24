---
code: M10-L06
slug: m10-l06-sorgu-dili-ve-dashboard
title: "Sorğu dili və dashboard"
track_slug: blue-team-ctf
track_title: "Blue Team və Müdafiə (SOC, Forensika, IR)"
track_position: 2
module_code: M10
module_slug: soc-log-analysis
module_title: "SOC və log analizi"
module_position: 7
phase: 3
difficulty: 3
est_minutes: 55
version: 1
status: published
prerequisites:
  - M10-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Sorğu dili və dashboard** müdafiə komandalarının (Blue Team) real insidentləri vaxtında aşkarlamaq, araşdırmaq və zərərsizləşdirmək üçün istifadə etdiyi əsas praktik bacarıqdır. Bu dərsdə həm nəzəri mexanizmi, həm də izolyasiyalı laboratoriyada real əmr çıxışları ilə yoxlamanı öyrənəcəksiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

Bu mövzunu **təhlükəsizlik kamerası mərkəzinə** bənzədin: sadəcə qeyd aparmaq kifayət deyil — vacib hadisəni səs-küydən ayırmaq, ardıcıllığı qurmaq və düzgün reaksiyanı dərhal vermək əsasdır.

### Memarlıq və İş Axını Diaqramı

```text
Raw Events -> Filter(time, severity) -> GroupBy(host) -> Count/Sum -> Threshold -> Anomaliya
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### filtr

**filtr** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `filtr` əlamətini yoxlayın.

### aqreqasiya

**aqreqasiya** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `aqreqasiya` əlamətini yoxlayın.

### vaxt pəncərəsi

**vaxt pəncərəsi** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `vaxt pəncərəsi` əlamətini yoxlayın.

### join məntiqi

**join məntiqi** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `join məntiqi` əlamətini yoxlayın.

### vizualizasiya

**vizualizasiya** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `vizualizasiya` əlamətini yoxlayın.

### hesabat

**hesabat** — `Sorğu dili və dashboard` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `hesabat` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r 'group_by(.host) | map({host:.[0].host, n:length}) | sort_by(.n) | last.host' /lab/fixtures/events.json
```

**Nümunə çıxış:**
```text
wrk-042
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

- **Lab:** SOC dashboard qur
- **CTF:** Sorğu ilə anomal hostu tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteyneri açıb `/lab/fixtures/` fayllarını araşdırın və nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Sorğu dili və dashboard` mövzusunda filtr, aqreqasiya, vaxt pəncərəsi, join məntiqi kimi anlayışların praktik tətbiqi öyrənildi.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OpenSearch Query DSL
- ELK KQL Guide

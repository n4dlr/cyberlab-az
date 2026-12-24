---
code: M11-L05
slug: m11-l05-deception
title: "Deception"
track_slug: blue-team-ctf
track_title: "Blue Team və Müdafiə (SOC, Forensika, IR)"
track_position: 2
module_code: M11
module_slug: detection-engineering
module_title: "Aşkarlama mühəndisliyi"
module_position: 8
phase: 3
difficulty: 3
est_minutes: 55
version: 1
status: published
prerequisites:
  - M11-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Deception** müdafiə komandalarının (Blue Team) real insidentləri vaxtında aşkarlamaq, araşdırmaq və zərərsizləşdirmək üçün istifadə etdiyi əsas praktik bacarıqdır. Bu dərsdə həm nəzəri mexanizmi, həm də izolyasiyalı laboratoriyada real əmr çıxışları ilə yoxlamanı öyrənəcəksiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

Bu mövzunu **təhlükəsizlik kamerası mərkəzinə** bənzədin: sadəcə qeyd aparmaq kifayət deyil — vacib hadisəni səs-küydən ayırmaq, ardıcıllığı qurmaq və düzgün reaksiyanı dərhal vermək əsasdır.

### Memarlıq və İş Axını Diaqramı

```text
Decoy Asset (Canary/Honeytoken) -> Zero legitimate use -> Any Access = High-Confidence Alert
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### honeypot

**honeypot** — `Deception` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `honeypot` əlamətini yoxlayın.

### honeytoken

**honeytoken** — `Deception` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `honeytoken` əlamətini yoxlayın.

### canary

**canary** — `Deception` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `canary` əlamətini yoxlayın.

### yerləşdirmə

**yerləşdirmə** — `Deception` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `yerləşdirmə` əlamətini yoxlayın.

### alert

**alert** — `Deception` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `alert` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.resource=="canary_db_creds") | .user' /lab/fixtures/canary_alerts.json
```

**Nümunə çıxış:**
```text
svc_contractor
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

- **Lab:** Lab honeypot qur
- **CTF:** Honeytoken-ə toxunan hesabı tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteyneri açıb `/lab/fixtures/` fayllarını araşdırın və nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Deception` mövzusunda honeypot, honeytoken, canary, yerləşdirmə kimi anlayışların praktik tətbiqi öyrənildi.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- NIST SP 800-172 Deception
- MITRE Engage

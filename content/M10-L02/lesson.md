---
code: M10-L02
slug: m10-l02-linux-loglari
title: "Linux logları"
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
  - M10-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Linux logları** müdafiə komandalarının (Blue Team) real insidentləri vaxtında aşkarlamaq, araşdırmaq və zərərsizləşdirmək üçün istifadə etdiyi əsas praktik bacarıqdır. Bu dərsdə həm nəzəri mexanizmi, həm də izolyasiyalı laboratoriyada real əmr çıxışları ilə yoxlamanı öyrənəcəksiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

Bu mövzunu **təhlükəsizlik kamerası mərkəzinə** bənzədin: sadəcə qeyd aparmaq kifayət deyil — vacib hadisəni səs-küydən ayırmaq, ardıcıllığı qurmaq və düzgün reaksiyanı dərhal vermək əsasdır.

### Memarlıq və İş Axını Diaqramı

```text
sshd/sudo -> rsyslog -> /var/log/auth.log | systemd-journald -> journalctl | auditd -> /var/log/audit/audit.log
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### auth.log

**auth.log** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `auth.log` əlamətini yoxlayın.

### journald

**journald** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `journald` əlamətini yoxlayın.

### auditd

**auditd** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `auditd` əlamətini yoxlayın.

### shell tarixi

**shell tarixi** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `shell tarixi` əlamətini yoxlayın.

### logrotate

**logrotate** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `logrotate` əlamətini yoxlayın.

### vaxt zonası

**vaxt zonası** — `Linux logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `vaxt zonası` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
grep 'Failed password' /lab/fixtures/auth.log | awk '{print $11}' | sort | uniq -c
```

**Nümunə çıxış:**
```text
5 203.0.113.77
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

- **Lab:** Brute force izlərini tap
- **CTF:** Hücumçunun ilk əmrini tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteyneri açıb `/lab/fixtures/` fayllarını araşdırın və nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Linux logları` mövzusunda auth.log, journald, auditd, shell tarixi kimi anlayışların praktik tətbiqi öyrənildi.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- Linux auditd man page
- systemd-journald docs

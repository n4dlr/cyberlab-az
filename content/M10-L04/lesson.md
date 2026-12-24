---
code: M10-L04
slug: m10-l04-veb-ve-sebeke-loglari
title: "Veb və şəbəkə logları"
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
  - M10-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Veb və şəbəkə logları** müdafiə komandalarının (Blue Team) real insidentləri vaxtında aşkarlamaq, araşdırmaq və zərərsizləşdirmək üçün istifadə etdiyi əsas praktik bacarıqdır. Bu dərsdə həm nəzəri mexanizmi, həm də izolyasiyalı laboratoriyada real əmr çıxışları ilə yoxlamanı öyrənəcəksiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

Bu mövzunu **təhlükəsizlik kamerası mərkəzinə** bənzədin: sadəcə qeyd aparmaq kifayət deyil — vacib hadisəni səs-küydən ayırmaq, ardıcıllığı qurmaq və düzgün reaksiyanı dərhal vermək əsasdır.

### Memarlıq və İş Axını Diaqramı

```text
Client -> [WAF] -> [Nginx access.log] -> App | DNS/Proxy -> [Zeek conn.log/dns.log]
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### access log

**access log** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `access log` əlamətini yoxlayın.

### WAF

**WAF** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `WAF` əlamətini yoxlayın.

### DNS log

**DNS log** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `DNS log` əlamətini yoxlayın.

### proxy

**proxy** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `proxy` əlamətini yoxlayın.

### NetFlow

**NetFlow** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `NetFlow` əlamətini yoxlayın.

### Zeek

**Zeek** — `Veb və şəbəkə logları` sahəsində əsas anlayışlardan biridir. Real mühitdə düzgün tətbiqi həm aşkarlama sürətini artırır, həm də yanlış həyəcanları (false positive) azaldır.

- **Praktik yoxlama:** Lab daxilində `/lab/fixtures/` altındakı süni dataset üzərində `Zeek` əlamətini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
grep '200 ' /lab/fixtures/access.log | grep -E 'backup|export'
```

**Nümunə çıxış:**
```text
198.51.100.9 GET /exports/payroll_2026.csv 200 84210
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

- **Lab:** Veb hücum zəncirini qur
- **CTF:** Sızdırılan faylın adını tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`
- İzolyasiyalı konteyneri açıb `/lab/fixtures/` fayllarını araşdırın və nəticəni `/lab/workspace/answer.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `Veb və şəbəkə logları` mövzusunda access log, WAF, DNS log, proxy kimi anlayışların praktik tətbiqi öyrənildi.
- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- Zeek Documentation
- OWASP Logging Cheat Sheet

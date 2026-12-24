---
code: M01-L02
slug: m01-l02-metn-emali
title: "Mətn emalı"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M01
module_slug: linux-fundamentals
module_title: "Linux"
module_position: 2
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M01-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kibertəhlükəsizlik mütəxəssisinin işinin böyük hissəsi **mətn axınlarını və logları** analiz etməkdir: minlərlə sətirlik `auth.log` və ya Nginx access log içindən şübhəli IP-ləri seçmək, `grep` ilə hücum izlərini tapmaq, `awk` ilə sütunları çıxarmaq və `sort | uniq -c` ilə ən aktiv hücumçuları sıralamaq. Linux-un fəlsəfəsi kiçik, bir işi mükəmməl görən alətləri **`|` (pipe)** ilə zəncirləməkdir.

### Gündəlik həyatdan bənzətmə (Analogy)

Mətn emalı zəncirini **su filtrasiya zavoduna** bənzədin:
- **`cat`:** Xam suyu çənə tökür.
- **`grep`:** İri daşları və ya yalnız müəyyən rəngli hissəcikləri saxlayan süzgəcdir.
- **`cut` / `awk`:** Suyun içindən yalnız lazım olan mineral sütununu ayırır.
- **`sort` və `uniq`:** Eyni elementləri yan-yana qoyub sayını hesablayır.
- **`|` (Pipe):** Bir mərhələnin çıxışını birbaşa növbəti mərhələnin girişinə ötürən borudur.

### Pipe Emalı Diaqramı

```text
[access.log (10,000 sətir)]
         |
         v  grep "401"
[Yalnız uğursuz girişlər (450 sətir)]
         |
         v  awk '{print $1}'
[IP siyahısı] ---> sort ---> uniq -c ---> sort -nr ---> [Top 5 Hücumçu IP]
```

<!-- section:subtopic-cat -->
## 1. `cat` (Faylı Oxuma və Birləşdirmə)

`cat` (`concatenate`) faylın məzmununu standart çıxışa verir. Böyük fayllar üçün `head`, `tail` və ya `less` daha uyğundur.

```bash
cat -n /etc/hosts | head -n 3
```
- `-n` (`--number`): Hər sətrin əvvəlinə sətir nömrəsi əlavə edir.
- `head -n 3`: Çıxışın yalnız ilk 3 sətrini göstərir.

**Nümunə çıxış:**
```text
     1  127.0.0.1       localhost
     2  ::1             localhost ip6-localhost ip6-loopback
```
**Praktik yoxlama:** `tail -n 5 /etc/passwd` ilə son 5 hesabı görün.

<!-- section:subtopic-grep -->
## 2. `grep` (Nümunə Axtarışı)

`grep` verilmiş şablona (pattern) uyğun sətirləri tapır.

```bash
grep -E -i -n "failed|denied" /lab/fixtures/sample.log
```
- `-E`: Genişləndirilmiş müntəzəm ifadələri (Extended Regex: `|`, `+`, `?`) aktivləşdirir.
- `-i`: Böyük-kiçik hərf fərqini nəzərə almır (`ignore-case`).
- `-n`: Uyğun gələn sətrin nömrəsini göstərir.

**Nümunə çıxış:**
```text
14:2026-12-24 10:01:02 FAILED login from 10.10.10.50
```
**Praktik yoxlama:** `grep -v "^#" /etc/ssh/sshd_config` əmrində `-v` bayrağının şərh sətirlərini necə kənarlaşdırdığını görün.

<!-- section:subtopic-sed -->
## 3. `sed` (Axın Redaktoru — Stream Editor)

`sed` faylı açmadan sətirləri əvəzləmək, silmək və ya seçmək üçün işlədilir.

```bash
echo "ip=10.0.0.5 status=FAIL" | sed -E 's/status=FAIL/status=BLOCKED/g'
```
- `-E`: Extended Regex dəstəyi.
- `'s/köhnə/yeni/g'`: `s` (substitute — əvəzlə), `g` (global — sətirdəki bütün uyğunluqları əvəzlə; əks halda yalnız birincisi dəyişir).

**Nümunə çıxış:**
```text
ip=10.0.0.5 status=BLOCKED
```
**Praktik yoxlama:** `sed -n '2,4p' /etc/passwd` ilə yalnız 2-dən 4-ə qədər olan sətirləri çap edin (`-n` susdurur, `p` çap edir).

<!-- section:subtopic-awk -->
## 4. `awk` (Sütun və Məntiq Emalı)

`awk` sətirləri ayırıcıya (default: boşluq) görə sahələrə (`$1`, `$2`, ..., `$NF` son sahə) bölür və şərtlərlə işləyir.

```bash
awk -F: '$3 >= 1000 {print $1, $3}' /etc/passwd
```
- `-F:`: Sahə ayırıcısını (Field Separator) `:` təyin edir.
- `$3 >= 1000`: 3-cü sütunun (UID) 1000 və ya daha böyük olduğu sətirləri seçir.
- `{print $1, $3}`: İstifadəçi adını (`$1`) və UID-ni (`$3`) çap edir.

**Nümunə çıxış:**
```text
student 1000
```
**Praktik yoxlama:** `awk 'END{print NR}' /etc/passwd` ilə cəmi sətir sayını (`NR`) çap edin.

<!-- section:subtopic-cut -->
## 5. `cut` (Sütun Kəsmə)

`cut` sadə ayırıcılı fayllardan (CSV, `/etc/passwd`) konkret sütunları tez çıxarmaq üçün istifadə olunur.

```bash
cut -d: -f1,7 /etc/passwd | head -n 3
```
- `-d:`: Ayırıcı simvolu (`delimiter`) `:` edir.
- `-f1,7`: 1-ci və 7-ci sahələri (istifadəçi adı və shell) seçir.

**Nümunə çıxış:**
```text
root:/bin/bash
daemon:/usr/sbin/nologin
```
**Praktik yoxlama:** `cut -c1-10 /etc/hosts` ilə hər sətrin ilk 10 simvolunu kəsin.

<!-- section:subtopic-sort -->
## 6. `sort` (Sıralama)

`sort` sətirləri əlifba və ya rəqəm sırası ilə düzür.

```bash
printf "10\n2\n100\n" | sort -n -r
```
- `-n` (`--numeric-sort`): Mətni əlifba kimi deyil (`100 < 2`), ədəd kimi sıralayır.
- `-r` (`--reverse`): Böyükdən kiçiyə tərsinə düzür.

**Nümunə çıxış:**
```text
100
10
2
```
**Praktik yoxlama:** `sort -u` parametrini (`unique`) istifadə edərək təkrarları silin.

<!-- section:subtopic-uniq -->
## 7. `uniq` (Təkrarlanan Sətirləri Sayma)

`uniq` **yalnız yanaşı duran** təkrarlanan sətirləri birləşdirir; buna görə həmişə `sort`-dan sonra çağırılır!

```bash
printf "10.0.0.1\n10.0.0.2\n10.0.0.1\n" | sort | uniq -c | sort -nr
```
- `-c` (`--count`): Hər unikal sətrin neçə dəfə təkrarlandığını qarşısına yazır.

**Nümunə çıxış:**
```text
      2 10.0.0.1
      1 10.0.0.2
```
**Praktik yoxlama:** `uniq -d` ilə yalnız ən azı 2 dəfə təkrarlanan sətirləri görün.

<!-- section:subtopic-pipe -->
## 8. `pipe` (`|`) və Redirection

`|` birinci komandanın `stdout`-unu ikinci komandanın `stdin`-inə bağlayır. Xəta çıxışını da (`stderr`) pipe-a ötürmək üçün `2>&1 |` yazılır.

```bash
grep "ERROR" /lab/fixtures/big_app.log | awk '{print $4}' | sort | uniq -c
```
- Hər `|` çıxışı birbaşa yaddaş buferi üzərindən növbəti prosesə ötürür — müvəqqəti fayl yaratmağa ehtiyac qalmır.

**Praktik yoxlama:** `echo "test" | tee /tmp/out.txt` ilə `tee` əmrinin həm ekrana, həm fayla yazdığını görün.

<!-- section:subtopic-regex -->
## 9. Müntəzəm İfadələr (`regex`)

**Regex** mətn axtarış şablonlarıdır:
- `^` sətir başlanğıcı, `$` sətir sonu
- `.` istənilən simvol, `\d` və ya `[0-9]` rəqəm
- `+` 1 və ya daha çox, `*` 0 və ya daha çox, `{n,m}` say intervalı

```bash
grep -Eo '([0-9]{1,3}\.){3}[0-9]{1,3}' /lab/fixtures/big_app.log | sort -u
```
- `-o` (`--only-matching`): Bütün sətri deyil, yalnız regex-ə uyğun gələn hissəni (IP ünvanını) çıxarır.

**Nümunə çıxış:**
```text
10.20.30.40
192.168.1.55
```
**Praktik yoxlama:** `grep -E '^[0-9]+$'` ilə yalnız rəqəmlərdən ibarət sətirləri seçin.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`uniq -c` eyni IP-ni iki dəfə ayrıca sayır:** `uniq` əvvəlində `sort` unudulub!
2. **`sort` `10`-u `2`-dən əvvəl qoyur:** `-n` (numeric) bayrağı verilməyib.
3. **`sed` sətirdə yalnız birinci sözü dəyişdi:** Sonuna `g` bayrağı (`s/a/b/g`) yazılmayıb.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Hücumçular loglarda öz IP-lərini `sed -i` ilə silməyə (log tampering) çalışır və ya konfiqurasiya fayllarında `grep -rn "password\|api_key"` ilə sirlər axtarır.
- **Aşkarlama (Blue Team):** `grep`/`awk`/`regex` ilə minlərlə sətirlik loglarda brute-force (`401`/`Failed password`), SQL injection (`UNION SELECT`) və skan izlərini saniyələr içində çıxarmaq.
- **Müdafiə (Hardening):** Logları mərkəzi syslog/SIEM serverinə dərhal ötürmək (lokal silinməyə qarşı), konfiqurasiyalarda açıq parol saxlamamaq və regex DoS (ReDoS) yaradan mürəkkəb backtracking şablonlarından qaçınmaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/events.log` böyük log faylını filtrləyib `/workspace/log_summary.json` yaradın:
  - `top_attacker_ip`: ən çox `AUTH_FAIL` yaradan IP ünvanı
  - `fail_count`: həmin IP-nin cəmi `AUTH_FAIL` sayı (tam ədəd)
- **CTF:** 1000+ sətirlik logun içində `SECRET_TOKEN=...` sətrini regex ilə çıxarın və `/workspace/extracted_flag.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `cat`, `grep`, `sed`, `awk`, `cut`, `sort`, `uniq` və `|` Linux-da log analizinin əsas mühərrikidir.
- Həmişə `sort | uniq -c | sort -nr` ardıcıllığından istifadə edin.
- **Rəsmi mənbələr:** GNU Coreutils (`cat`, `cut`, `sort`, `uniq`), GNU Grep, GNU Sed, GNU Awk Manual.
- **Yoxlanma tarixi:** `2026-12-24`

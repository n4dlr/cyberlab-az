---
code: M01-L03
slug: m01-l03-istifadeciler-ve-icazeler
title: "İstifadəçilər və icazələr"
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
  - M01-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Linux çoxistifadəçili sistemdir. Hər prosesin bir istifadəçi (**UID**) və qrup (**GID**) kimliyi, hər faylın isə kimin oxuya (`r`), yaza (`w`) və icra edə (`x`) biləcəyini müəyyən edən icazə bitləri var. Kibertəhlükəsizlikdə səhv verilmiş icazələr (`chmod 777`, dünyaya açıq SSH açarı və ya səhv **SUID** binarı) imtiyaz yüksəltmə (Privilege Escalation) və məlumat sızmasının bir nömrəli səbəbidir.

### Gündəlik həyatdan bənzətmə (Analogy)

İcazə modelini **ofis binasının elektron kart sisteminə** bənzədin:
- **Owner (`u`):** Otağın sahibi.
- **Group (`g`):** Şöbə əməkdaşları.
- **Others (`o`):** Binaya girən kənar qonaqlar.
- **SUID:** Qonağın yalnız bir xüsusi avtomatın düyməsini basarkən müvəqqəti olaraq direktorun kartından istifadə etməsidir (çox diqqətli verilməlidir!).
- **Sticky bit:** Ümumi elan lövhəsində hər kəs kağız yapışdıra bilər, amma yalnız öz yapışdırdığı kağızı qopara bilər.

### İcazə Bitləri Diaqramı

```text
  Xüsusi Bit (4=SUID, 2=SGID, 1=Sticky)
       |
  [ 0 | 7 | 5 | 0 ]
        |   |   |
        u   g   o
       rwx r-x ---
      (4+2+1) (4+1) (0)
```

<!-- section:subtopic-uid-gid -->
## 1. `uid` və `gid` (İstifadəçi və Qrup İdentifikatorları)

Linux kerneli adları deyil, rəqəmləri tanıyır: **`UID 0` = `root`** (tam səlahiyyət), adi istifadəçilər adətən `1000+` olur. İstifadəçi qeydləri `/etc/passwd`, parol hash-ləri `/etc/shadow`, qruplar `/etc/group` faylındadır.

```bash
id && grep "^$(whoami):" /etc/passwd
```
- `id`: Cari istifadəçinin `uid`, əsas `gid` və üzv olduğu bütün əlavə qrupları göstərir.

**Nümunə çıxış:**
```text
uid=1000(student) gid=1000(student) groups=1000(student)
student:x:1000:1000::/home/student:/bin/bash
```
**Praktik yoxlama:** `id -u` və `id -G` ilə yalnız rəqəmli UID və GID-ləri görün.

<!-- section:subtopic-chmod -->
## 2. `chmod` (İcazə Dəyişdirmə)

`chmod` həm simvolik (`u+x`, `go-rwx`), həm də oktal (`600`, `750`) formatda işləyir (`r=4`, `w=2`, `x=1`).

```bash
touch /tmp/key.pem && chmod 0600 /tmp/key.pem && stat -c '%a %A' /tmp/key.pem
```
- `0600`: Yalnız sahibinə oxumaq və yazmaq (`rw-------`), qrupa və digərlərinə sıfır icazə.

**Nümunə çıxış:**
```text
600 -rw-------
```
**Praktik yoxlama:** `chmod u+x,go-w /tmp/script.sh` ilə simvolik icazə dəyişimini sınaqdan keçirin.

<!-- section:subtopic-chown -->
## 3. `chown` (Sahib və Qrup Dəyişdirmə)

`chown user:group fayl` faylın sahibini və qrupunu dəyişir (`-R` rekursiv). Adi istifadəçi başqa istifadəçiyə sahibliyi ötürə bilməz (təhlükəsizlik/kvota qorunması), lakin öz üzv olduğu qrupa `chgrp` ilə dəyişə bilər.

```bash
chgrp $(id -gn) /tmp/key.pem && ls -l /tmp/key.pem
```
- `id -gn`: Cari əsas qrupun adını qaytarır.
- `chgrp`: Faylın qrup sahibini dəyişir.

**Praktik yoxlama:** `stat -c '%U:%G' /tmp/key.pem` ilə sahibin adını və qrupunu yoxlayın.

<!-- section:subtopic-umask -->
## 4. `umask` (İlkin İcazə Maskası)

Yeni fayl (`666` baza) və ya qovluq (`777` baza) yaradıldıqda hansı icazə bitlərinin **çıxılacağını** `umask` təyin edir. Məsələn `umask 0027` olduqda yeni fayl `666 - 027 = 640`, yeni qovluq `777 - 027 = 750` olur.

```bash
(umask 0077 && touch /tmp/private_umask.txt && stat -c '%a' /tmp/private_umask.txt)
```
- `( ... )`: Alt shell yaradır ki, əsas shell-in `umask` dəyəri dəyişməsin.
- `0077`: Qrup və digərləri üçün bütün bitləri (`rwx`) söndürür.

**Nümunə çıxış:**
```text
600
```
**Praktik yoxlama:** Shell-də `umask` yazaraq cari maskanı yoxlayın.

<!-- section:subtopic-suid -->
## 5. SUID (`4xxx` — Set User ID)

İcra olunan faylda **SUID** biti (`s` sahib hissəsində, oktal `4000`) varsa, proqram işə düşəndə çağırılan istifadəçinin deyil, **faylın sahibinin** (məs. `root`) UID-si ilə işləyir (`passwd` kimi).

```bash
ls -l /usr/bin/passwd
```
- `-rwsr-xr-x`: Sahibin `x` yerindəki `s` hərfi SUID bitinin aktiv olduğunu göstərir.

**Nümunə çıxış:**
```text
-rwsr-xr-x 1 root root 59976 Mar 23 2024 /usr/bin/passwd
```
**Praktik yoxlama:** `find /usr -perm -4000 -type f 2>/dev/null` ilə SUID binarları siyahılayın.

<!-- section:subtopic-sgid -->
## 6. SGID (`2xxx` — Set Group ID)

- **Faylda:** Proqram faylın qrup sahibi adından icra olunur.
- **Qovluqda:** Qovluq daxilində yaradılan bütün yeni fayllar avtomatik olaraq valideyn qovluğun qrupuna miras alır (komanda işində faydalıdır).

```bash
mkdir -p /tmp/team_dir && chmod 2770 /tmp/team_dir && stat -c '%a %A' /tmp/team_dir
```
- `2770`: `2` (SGID), `770` (`rwxrws---`).

**Nümunə çıxış:**
```text
2770 drwxrws---
```
**Praktik yoxlama:** `/tmp/team_dir` içində yeni fayl yaradıb qrupunun avtomatik miras almasını yoxlayın.

<!-- section:subtopic-sticky -->
## 7. Sticky Bit (`1xxx`)

Qovluqda **Sticky bit** (`t` digərləri hissəsində, oktal `1000`) olduqda hamı fayl yarada bilər, lakin yalnız faylın sahibi, qovluğun sahibi və ya `root` onu silə bilər (`/tmp` = `1777`).

```bash
stat -c '%a %A %n' /tmp
```
- `1777 drwxrwxrwt`: Sonundakı `t` Sticky bitdir.

**Nümunə çıxış:**
```text
1777 drwxrwxrwt /tmp
```
**Praktik yoxlama:** `chmod 1775 /tmp/shared_box` ilə sticky bit tətbiq edin.

<!-- section:subtopic-acl -->
## 8. ACL (Access Control Lists — `getfacl` / `setfacl`)

Standart `u/g/o` modeli yalnız bir istifadəçi və bir qrup dəstəkləyir. **POSIX ACL** konkret əlavə istifadəçilərə incə icazələr verməyə imkan verir.

```bash
touch /tmp/acl_demo.txt && setfacl -m u:student:rw /tmp/acl_demo.txt && getfacl -p /tmp/acl_demo.txt
```
- `setfacl -m u:student:rw`: ACL qaydalarını dəyişir (`-m` modify), `student` istifadəçisinə `rw` icazəsi verir.
- `getfacl -p`: Tam yolu saxlayaraq (`--absolute-names`) mövcud ACL-ləri göstərir.

**Nümunə çıxış:**
```text
# file: /tmp/acl_demo.txt
user::rw-
user:student:rw-
mask::rw-
```
**Praktik yoxlama:** `ls -l /tmp/acl_demo.txt` çıxışında icazələrin sonunda `+` işarəsinin (ACL mövcudluğu) göründüyünü yoxlayın.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`ssh` xətası: `Permissions 0644 for 'id_ed25519' are too open`:** Şəxsi açar `0600` olmalıdır (`chmod 600`).
2. **Qovluğa `cd` olmur, halbuki `r` icazəsi var:** Qovluğa daxil olmaq üçün **`x` (execute/search)** icazəsi tələb olunur.
3. **`ls -l`-də `S` və ya `T` böyük hərflədir:** Altında `x` icazəsi yoxdur (`S` = SUID ilman `x`).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Zəif icazəli `/etc/shadow` və ya `sudo` fayllarını oxumaq, dünya üçün yazılabilən (`o+w`) cron/servis skriptlərini dəyişdirmək, icazəsiz **SUID** binarlar (`GTFOBins`: `find`, `vim`, `python`) vasitəsilə `root` olmaq.
- **Aşkarlama (Blue Team):** `find / -xdev \( -perm -4000 -o -perm -2000 \) -type f` ilə SUID/SGID binarları mütəmadi audit etmək; dünya üçün yazılabilən faylları (`-perm -0002`) izləmək.
- **Müdafiə (Hardening):** Ən az imtiyaz (Least Privilege) prinsipi, `umask 0027` və ya `0077`, gizli açarlara `0600`, konteynerlərdə `no-new-privileges:true` (SUID yüksəltməsini kerneldə bloklayır!).

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/broken_perms/` qovluğundan faylları `/workspace/fixed_perms/` qovluğuna köçürün və səhv icazələri düzəldin:
  - `private.key` -> `0600`
  - `run_audit.sh` -> `0750`
  - `shared_drop/` qovluğu -> `1770` (sticky + qrup)
- **CTF:** `/lab/fixtures/group_vault/` daxilində düzgün ACL/qrup icazəsini yoxlayıb flag faylını oxuyun və nəticəni `/workspace/perms_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `UID 0` tam imtiyazlı `root`-dur; adi servislər minimum UID ilə işləməlidir.
- `chmod`, `chown`, `umask`, `SUID/SGID/Sticky` və `ACL` fayl səviyyəli giriş nəzarətinin əsasıdır.
- **Rəsmi mənbələr:** POSIX.1e ACL (`getfacl(1)`, `setfacl(1)`), GNU Coreutils `chmod(1)`, Linux `credentials(7)`.
- **Yoxlanma tarixi:** `2026-12-24`

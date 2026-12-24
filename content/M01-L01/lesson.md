---
code: M01-L01
slug: m01-l01-fayl-sistemi-ve-naviqasiya
title: "Fayl sistemi və naviqasiya"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M01
module_slug: linux-fundamentals
module_title: "Linux"
module_position: 2
phase: 2
difficulty: 2
est_minutes: 50
version: 1
status: published
prerequisites:
  - M00-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Linux sistemində konfiqurasiyalardan tutmuş proseslərə və qurğulara qədər demək olar ki, **hər şey fayl kimi təqdim olunur**. Kibertəhlükəsizlikdə zərərli skripti aşkarlamaq, gizlədilmiş konfiqurasiya faylını tapmaq, simvolik link (symlink) hücumlarını anlamaq və ya qoşulmuş diskləri yoxlamaq üçün Linux fayl sistemi ağacında sürətli və dəqiq naviqasiya bacarığı əsas şərtdir.

### Gündəlik həyatdan bənzətmə (Analogy)

Linux fayl sistemini **nəhəng bir arxiv binasına** bənzədin:
- **`/` (Kök qovluq / Root):** Binanın əsas giriş foyesi — hər otağa yol buradan başlayır.
- **Mütləq yol (`/etc/passwd`):** Binanın baş qapısından başlayaraq otağın tam ünvanı.
- **Nisbi yol (`./notes.txt`):** Hazırda dayandığınız otağa nəzərən istiqamət.
- **`inode`:** Hər sənədin üzərindəki rəqəmli inventar nömrəsi (ad dəyişsə də inventar nömrəsi eyni qalır).
- **Hard vs Symbolic Link:** Hard link eyni inventar nömrəsinə işarə edən ikinci ad lövhəsidir; Symbolic link isə başqa otağa yönləndirən yol nişanıdır.

### Linux FHS Ağac Diaqramı

```text
/ (Kök / Root)
├── bin -> /usr/bin   (Əsas istifadəçi əmrləri: ls, cat)
├── etc               (Sistem konfiqurasiyaları: passwd, ssh/)
├── home              (İstifadəçi ev qovluqları: /home/student)
├── var               (Dəyişən məlumatlar: /var/log, /var/www)
├── tmp               (Müvəqqəti fayllar — dünya üçün yazılabilən)
├── dev               (Qurğu faylları: /dev/null, /dev/sda)
└── proc              (Kernel və proses virtual fayl sistemi)
```

<!-- section:subtopic-fhs -->
## 1. FHS (Filesystem Hierarchy Standard)

**FHS** Linux paylamalarında qovluqların standart yerləşmə qaydasıdır: `/etc` konfiqurasiya, `/var/log` loglar, `/tmp` müvəqqəti fayllar, `/usr` proqramlar, `/home` istifadəçi faylları üçündür.

```bash
ls -d /etc /var/log /tmp /home
```
- `ls`: Qovluq/fayl siyahısını göstərir.
- `-d` (`--directory`): Qovluğun içini deyil, qovluğun öz məlumatını göstərir.

**Nümunə çıxış:**
```text
/etc  /home  /tmp  /var/log
```
**Praktik yoxlama:** `ls /proc/self` icra edərək cari prosesin öz virtual fayllarını görün.

<!-- section:subtopic-paths -->
## 2. Mütləq və Nisbi Yol (Absolute vs Relative Path)

- **Mütləq yol (Absolute path):** Həmişə `/` ilə başlayır (`/workspace/data.txt`).
- **Nisbi yol (Relative path):** Cari qovluğa (`.` cari, `..` valideyn) nisbətən yazılır (`../lab/verify.py`).

```bash
pwd && cd /tmp && pwd && cd - >/dev/null
```
- `pwd`: Hazırkı işçi qovluğun mütləq yolunu çap edir.
- `cd -`: Əvvəlki işçi qovluğa geri qayıdır.

**Nümunə çıxış:**
```text
/workspace
/tmp
```
**Praktik yoxlama:** `realpath ../workspace` ilə nisbi yolun mütləq qarşılığını görün.

<!-- section:subtopic-ls -->
## 3. `ls` (Siyahılama və Gizli Fayllar)

Linux-da nöqtə (`.`) ilə başlayan fayllar (`.bashrc`, `.ssh`) standart siyahıda gizlidir.

```bash
ls -laht /workspace
```
- `-l`: Uzun format (icazələr, link sayı, sahibi, ölçü, tarix).
- `-a`: `.` ilə başlayan gizli faylları da göstərir.
- `-h`: Ölçüləri insan oxuyacağı vahiddə (`K`, `M`) göstərir.
- `-t`: Dəyişdirilmə vaxtına görə yenidən köhnəyə düzür.

**Nümunə çıxış:**
```text
total 8.0K
drwxr-xr-x 2 student student 4.0K Dec 24 12:00 .
-rw------- 1 student student  128 Dec 24 11:59 .secret_note
```
**Praktik yoxlama:** `ls -la /etc/ssh` ilə gizli və ya məhdud icazəli faylları yoxlayın.

<!-- section:subtopic-find -->
## 4. `find` (Dərin Fayl Axtarışı)

`find` qovluq ağacında ad, tip, ölçü, icazə və ya dəyişmə vaxtına görə axtarış aparır.

```bash
find /workspace -type f -name "*.conf" -size -1M 2>/dev/null
```
- `/workspace`: Axtarışın başlanğıc qovluğu.
- `-type f`: Yalnız adi faylları (`f`) seçir (`d` qovluq, `l` linkdir).
- `-name "*.conf"`: Adı `.conf` ilə bitən fayllar.
- `-size -1M`: Ölçüsü 1 MiB-dan kiçik fayllar.
- `2>/dev/null`: İcazəsiz qovluqlardan gələn `Permission denied` xətalarını gizlədir.

**Nümunə çıxış:**
```text
/workspace/app/local.conf
```
**Praktik yoxlama:** `find /etc -maxdepth 2 -name "passwd"` əmri ilə axtarış dərinliyini məhdudlaşdırın.

<!-- section:subtopic-links -->
## 5. Linklər (Hard Link vs Symbolic Link)

- **Hard link (`ln a b`):** Eyni `inode`-a bağlanan ikinci fayl adı; orijinal ad silinsə belə data qalır. Qovluqlar və fərqli fayl sistemləri arasında yaradıla bilməz.
- **Symbolic link (`ln -s a b`):** Başqa faylın yoluna işarə edən xüsusi link faylıdır; hədəf silinsə link qırılır (dangling symlink).

```bash
ln -s /etc/hosts /tmp/hosts_link && ls -l /tmp/hosts_link
```
- `-s` (`--symbolic`): Hard link əvəzinə simvolik link yaradır.

**Nümunə çıxış:**
```text
lrwxrwxrwx 1 student student 10 Dec 24 12:05 /tmp/hosts_link -> /etc/hosts
```
**Praktik yoxlama:** `readlink -f /tmp/hosts_link` ilə linkin əsl hədəf yolunu görün.

<!-- section:subtopic-inode -->
## 6. `inode` (İndeks Düyünü)

Faylın adı qovluq girişində saxlanır, faylın metadatası (sahib, icazə, vaxt möhürləri, data blok ünvanları) isə **`inode`** strukturunda saxlanır.

```bash
stat -c '%i %h %n' /etc/hosts
```
- `stat`: Faylın inode və metadata detallarını göstərir.
- `-c '%i %h %n'`: `%i` inode nömrəsi, `%h` hard link sayı, `%n` fayl adı.

**Nümunə çıxış:**
```text
524312 1 /etc/hosts
```
**Praktik yoxlama:** `ls -li /etc/hosts` ilə ilk sütunda inode nömrəsini görün.

<!-- section:subtopic-mount -->
## 7. `mount` (Fayl Sistemlərinin Qoşulması)

Linux-da bütün disklər və virtual fayl sistemləri vahid kök ağacına **qoşulur (mount)**. Təhlükəsizlikdə `noexec`, `nosuid`, `nodev` və `ro` (read-only) bayraqları çox vacibdir.

```bash
mount | grep -E ' / | /tmp ' | head -n 3
```
- `mount`: Arqumentsiz icra edildikdə hazırda qoşulu olan bütün fayl sistemlərini və onların bayraqlarını (`rw`, `nosuid`, `noexec`, `ro`) göstərir.

**Nümunə çıxış:**
```text
tmpfs on /tmp type tmpfs (rw,nosuid,relatime,size=65536k)
```
**Praktik yoxlama:** `findmnt -o TARGET,FSTYPE,OPTIONS /tmp` ilə `/tmp` üzərindəki təhlükəsizlik bayraqlarını yoxlayın.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`find` çoxlu `Permission denied` çıxarır:** Sona `2>/dev/null` əlavə edin.
2. **Symlink yaradıldı, amma `No such file` verir:** Nisbi yol linkin yerləşdiyi qovluğa nəzərən hesablanır; `ln -s` zamanı mütləq yol istifadə edin.
3. **Diskdə yer var, amma fayl yaradılmır:** `df -i` ilə inode-ların 100% dolub-dolmadığını yoxlayın.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Symlink race hücumları (məs. `/tmp`-də imtiyazlı prosesin yazdığı faylı `/etc/shadow` üzərinə yönləndirmək), gizli `.` qovluqlarda (`/dev/shm/.x`) backdoor saxlamaq, `noexec` olmayan `/tmp`-dən binar işə salmaq.
- **Aşkarlama (Blue Team):** `/tmp`, `/dev/shm`, `/var/tmp` qovluqlarında yeni gizli və ya icra olunan faylları (`find /tmp -executable -o -name ".*"`) axtarmaq, inode/ctime dəyişikliklərini izləmək.
- **Müdafiə (Hardening):** `/tmp` və `/var/tmp` bölmələrini `nodev,nosuid,noexec` ilə mount etmək, kernel səviyyəsində `fs.protected_symlinks=1` və `fs.protected_hardlinks=1` aktiv saxlamaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/tree_lab` qovluq ağacını araşdırın (yoxdursa özünüz test strukturu yaradın) və `/workspace/nav_report.json` faylına aşağıdakıları yazın:
  - `hosts_inode`: `/etc/hosts` faylının inode nömrəsi (tam ədəd)
  - `symlink_target`: `/workspace/link_to_hosts` simvolik linki yaradın (`/etc/hosts`-a işarə edən) və `os.path.realpath` dəyərini yazın
  - `hidden_secret`: `/lab/fixtures/deep/.hidden_dir/.vault_flag.txt` (və ya lab mühitində verilmiş gizli fayl) içindəki dəyəri tapıb yazın.
- **CTF:** Dərində gizlədilmiş `.vault_flag.txt` faylını `find` ilə tapıb məzmununu `nav_report.json` daxilinə əlavə edin və `verify.py` icra edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- FHS bütün Linux fayl strukturunu standartlaşdırır; mütləq yol `/` ilə başlayır.
- `ls -la`, `find`, `stat`, `ln -s` və `mount` fayl sistemini analiz etməyin əsas alətləridir.
- **Rəsmi mənbələr:** Filesystem Hierarchy Standard (refspecs.linuxfoundation.org/FHS_3.0), Linux `man7.org`: `find(1)`, `stat(1)`, `ln(1)`, `mount(8)`.
- **Yoxlanma tarixi:** `2026-12-24`

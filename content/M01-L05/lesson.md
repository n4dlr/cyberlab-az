---
code: M01-L05
slug: m01-l05-paketler-ve-diskler
title: "Paketlər və disklər"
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
  - M01-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Linux serverin saxlanması və təhlükəsizliyi iki əsas sütun üzərində dayanır: **proqram təminatının imzalanmış paketlərlə idarəsi (`apt`)** və **saxlama sahələrinin (disk bölmələri, `fstab`, `LVM`, arxivlər) düzgün təşkili**. Təhlükəsizlikdə saxta repozitoriya (Supply Chain attack), imzalanmamış `.deb` paketi və ya `tar` arxiv zəncirlərində gizlədilmiş məlumatların açılması tez-tez qarşıya çıxır.

### Gündəlik həyatdan bənzətmə (Analogy)

- **`apt` və İmza (GPG):** Rəsmi mağazadan möhürlü (imzalı) dərman almaq kimidir — möhür qırıqdırsa (`NO_PUBKEY` / `BADSIG`), içində zərərli kod ola bilər.
- **`LVM` (Logical Volume Manager):** Fiziki diskləri bir böyük su çəninə töküb istənilən otağa elastik borularla (Logical Volume) paylamaqdır — disk dolanda sistem söndürülmədən böyüdülə bilir.

### Paket İmzası və LVM Diaqramı

```text
[Repozitoriya (sources.list)] --(GPG İmza Yoxlaması)--> [apt / dpkg]
                                                               |
[Fiziki Disk (/dev/sdb)] -> [PV] -> [VG (Volume Group)] -> [LV] -> [ext4] -> [/etc/fstab]
```

<!-- section:subtopic-apt -->
## 1. `apt` (Paket İdarəçisi)

Debian/Ubuntu sistemlərində aşağı səviyyəli alət `dpkg`, asılılıqları avtomatik həll edən yüksək səviyyəli alət isə `apt`-dır.

```text
apt-get update && apt-get install -y --no-install-recommends jq
```
- `update`: `/etc/apt/sources.list` siyahısından paket indeksini yeniləyir.
- `-y`: Təsdiq suallarına avtomatik `yes` deyir.
- `--no-install-recommends`: Lazımsız tövsiyə paketlərini quraşdırmayaraq hücum səthini kiçildir.

**Praktik yoxlama:** `dpkg -l | head -n 10` ilə sistemdə quraşdırılmış paketləri görün.

<!-- section:subtopic-repo -->
## 2. Repozitoriya (`/etc/apt/sources.list` və `.sources`)

Repozitoriyalar `/etc/apt/sources.list` və `/etc/apt/sources.list.d/` daxilində saxlanır. Hər sətir formatı: `deb [signed-by=/usr/share/keyrings/...] https://... bookworm main`.

```bash
ls -la /etc/apt/sources.list* 2>/dev/null || echo "Offline lab mühiti"
```
**Praktik yoxlama:** Repozitoriya URL-lərində `http://` əvəzinə `https://` və `signed-by` açar bağlamasının istifadə olunduğunu yoxlayın.

<!-- section:subtopic-signatures -->
## 3. Paket İmzaları (GPG Verification)

`apt` endirilən `Release` faylının kriptoqrafik imzasını `/etc/apt/trusted.gpg.d/` və ya `signed-by` açarı ilə yoxlayır, sonra hər `.deb` faylının **SHA256** hash-ini müqayisə edir.

```bash
sha256sum /lab/fixtures/archive_chain.tar.gz 2>/dev/null || echo "SHA256 nümunə yoxlaması"
```
- `sha256sum`: Faylın 256-bit kriptoqrafik barmaq izini hesablayır.

**Praktik yoxlama:** `dpkg-deb -I` (və ya `dpkg -s python3`) ilə paketin versiya və saxlayıcı (Maintainer) məlumatına baxın.

<!-- section:subtopic-fdisk -->
## 4. `fdisk` (Disk Bölmələndirmə)

`fdisk` MBR və GPT disk bölmələrini yaratmaq, silmək və siyahılamaq üçün işlədilir (`fdisk -l`). Skriptləşdirmədə `sfdisk` üstündür.

```text
fdisk -l /dev/sda
```
- `-l`: Diskin sektor ölçüsünü, bölmə cədvəli tipini (`gpt`/`dos`) və bütün bölmələri çap edir.

**Praktik yoxlama:** `lsblk -f` ilə blok qurğuların UUID və fayl sistemi tipini görün.

<!-- section:subtopic-fstab -->
## 5. `/etc/fstab` (Daimi Qoşulma Cədvəli)

Sistem açılarkən hansı bölmənin hara və hansı seçimlərlə mount ediləcəyi `/etc/fstab` faylında yazılır:
`<UUID=...>  <mount_nöqtəsi>  <fs_tipi>  <seçimlər>  <dump>  <pass>`

```text
UUID=1234-ABCD  /var/data  ext4  defaults,nodev,nosuid,noexec  0  2
```
- `UUID=...`: Disk adı (`/dev/sdb1`) dəyişsə belə səhv qoşulmanın qarşısını alır.
- `nodev,nosuid,noexec`: Təhlükəsizlik bayraqları.

**Praktik yoxlama:** `mount -a` (xətasızsa) `/etc/fstab` sintaksisini yoxlayır.

<!-- section:subtopic-lvm -->
## 6. `LVM` (Logical Volume Manager)

LVM üç qatdan ibarətdir:
1. **PV (Physical Volume):** `pvcreate /dev/sdb1`
2. **VG (Volume Group):** `vgcreate vg_data /dev/sdb1`
3. **LV (Logical Volume):** `lvcreate -L 10G -n lv_logs vg_data`

```text
lvextend -r -L +5G /dev/vg_data/lv_logs
```
- `-r` (`--resizefs`): Məntiqi həcmi böyüdərkən içindəki fayl sistemini (`ext4`/`xfs`) də avtomatik genişləndirir.
- `-L +5G`: Ölçüyə 5 GiB əlavə edir.

<!-- section:subtopic-archive -->
## 7. Arxivləmə (`tar`, `gzip`, `bzip2`, `xz`)

Linux-da `tar` faylları bir arxivdə toplayır, `gzip` (`.gz`), `bzip2` (`.bz2`), `xz` (`.xz`) isə sıxışdırır.

```bash
tar -czvf /tmp/backup.tar.gz -C /etc hosts
```
- `-c`: Yeni arxiv yarat (`create`). `-x` açmaq (`extract`), `-t` siyahılamaq (`list`) üçündür.
- `-z`: `gzip` sıxışdırması (`-j` bzip2, `-J` xz).
- `-v`: İşlənən faylları ekranda göstər (`verbose`).
- `-f`: Arxiv faylının adını təyin et (`file`).
- `-C /etc`: Arxivləmədən əvvəl `/etc` qovluğuna keçir.

**Nümunə çıxış:**
```text
hosts
```
**Praktik yoxlama:** `tar -tzf /tmp/backup.tar.gz` ilə arxivi açmadan içindəkiləri siyahılayın.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`fstab` səhvinə görə sistem açılmır:** `nofail` seçimi olmayan əskik disk boot-u emergency mode-a sala bilər; əlavə disklərdə `nofail` istifadə edin.
2. **`tar: Error is not recoverable`:** `.tar.xz` faylını `-z` (gzip) ilə açmağa çalışırsınız; `tar -xf` avtomatik formatı tanıyır.
3. **`dpkg` yarımçıq qalıb:** `dpkg --configure -a` ilə tamamlayın.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **Tar Slip (Zip Slip / Path Traversal):** Arxivin içində `../../../etc/cron.d/pwn` kimi nisbi yollar varsa, köhnə/zəif açıcılar faylı hədəf qovluqdan kənara yazır. Həmçinin etibarsız 3-cü tərəf `apt` repozitoriyalarından (PPA/unsigned) troyanlaşdırılmış `.deb` paketlərinin yüklənməsi.
- **Aşkarlama (Blue Team):** Arxivi açmazdan əvvəl `tar -tf` ilə `..` və ya `/` başlanğıclı yolları yoxlamaq; `debsums` ilə quraşdırılmış paket fayllarının hash-lərini yoxlamaq.
- **Müdafiə (Hardening):** Yalnız imzalı repozitoriyalar (`signed-by`), `AllowInsecureRepositories=false`, `/etc/fstab`-da `nodev,nosuid,noexec`, arxivləri əvvəlcə boş/təcrid olunmuş qovluqda yoxlayıb açmaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** Offline lokal paket metadatasını yoxlayın və `tar` arxivini yaradıb SHA256 hash-ini hesablayın.
- **CTF:** `/lab/fixtures/chain_step1.tar.xz` iç-içə arxiv zəncirini (`.tar.xz` -> `.tar.bz2` -> `.tar.gz`) açaraq daxilindəki `flag.txt` faylını oxuyun və nəticəni `/workspace/archive_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `apt` paket imzaları tədarük zənciri (Supply Chain) hücumlarına qarşı əsas müdafiədir.
- `fdisk`, `/etc/fstab` və `LVM` disk idarəçiliyini, `tar` isə təhlükəsiz arxivləməni təmin edir.
- **Rəsmi mənbələr:** `apt(8)`, `apt-secure(8)`, `fstab(5)`, `lvm(8)`, `tar(1)`.
- **Yoxlanma tarixi:** `2026-12-24`

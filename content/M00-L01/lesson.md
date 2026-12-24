---
code: M00-L01
slug: m00-l01-komputer-nece-isleyir
title: "Kompüter necə işləyir"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M00
module_slug: computer-and-virtualization
module_title: "Kompüter və virtualizasiya"
module_position: 1
phase: 1
difficulty: 1
est_minutes: 45
version: 1
status: published
prerequisites: []
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kompüter kənardan mürəkkəb görünən bir qutu olsa da, əslində dörd əsas hissənin əməkdaşlığı ilə işləyir: **Mərkəzi Prosessor (CPU — Central Processing Unit)**, **Əməli Yaddaş (RAM — Random Access Memory)**, **Daimi Yaddaş (Disk / SSD)** və **Giriş-Çıxış qurğuları (I/O — Input/Output)**. Kibertəhlükəsizlikdə istər zərərli proqramı (malware) analiz edin, istər yaddaşdan (RAM) parol izi axtarın, istərsə də proseslərin icrasına nəzarət edin — sistemin aparat səviyyəsində necə işlədiyini bilmədən zəiflikləri başa düşmək mümkün deyil.

### Gündəlik həyatdan bənzətmə (Analogy)

Kompüteri bir **mətbəxə** bənzədin:
- **CPU (Aşpaz):** Reseptdəki addımları bir-bir oxuyur və yeməyi hazırlayır.
- **RAM (İş masası):** Aşpazın dərhal əlinin altında olan inqrediyentlərdir. Masada yer məhduddur, amma hər şeyə saniyədə əl çatır. İş bitəndə (elektrik kəsiləndə) masa təmizlənir.
- **Disk / SSD (Soyuducu və rəflər):** Uzunmüddətli anbar. Elektrik sönsə belə məhsullar orada qalır, lakin masadan xeyli yavaşdır.
- **Giriş-Çıxış / I/O (Qapı və pəncərə):** Kənardan sifarişlərin (klaviatura, şəbəkə) gəldiyi və hazır yeməyin (ekran, şəbəkə paketi) çıxdığı kanallar.

### Sistem Arxitekturası Diaqramı

```text
+------------------+       Sistem Şini (Bus)       +---------------------+
|   Giriş-Çıxış    | <---------------------------> |   Mərkəzi Prosessor |
| (I/O: Klaviatura,|                               |        (CPU)        |
|  Şəbəkə, Ekran)  |                               | [Registrlər] [ALU]  |
+------------------+                               +---------------------+
                                                              ^
                                                              | Yaddaş Şini
                                                              v
+------------------+     DMA / Kontroller          +---------------------+
|  Daimi Yaddaş    | <---------------------------> |    Əməli Yaddaş     |
|  (HDD / NVMe SSD)|                               |        (RAM)        |
+------------------+                               +---------------------+
```

<!-- section:subtopic-cpu -->
## 1. CPU (Mərkəzi Prosessor)

**CPU (Central Processing Unit)** proqram təlimatlarını ardıcıl icra edən mərkəzi çipdir. Hər təlimat **Fetch – Decode – Execute** (Oxu – Deşifrə et – İcra et) dövrü ilə işləyir. CPU daxilində **registrlər (registers)** adlanan ultra-sürətli kiçik yaddaş xanaları, **ALU (Arithmetic Logic Unit)** və **L1/L2/L3 keş (cache)** yaddaşları yerləşir.

### Əmr nümunəsi və parametrlərin izahı

```bash
lscpu -e=CPU,CORE,SOCKET,NODE
```
- `lscpu`: Prosessor arxitekturası və nüvə məlumatlarını göstərən utilit.
- `-e`: Cədvəl formatında (`extended`) hər məntiqi CPU sətrini çap edir.
- `=CPU,CORE,SOCKET,NODE`: Çıxışda yalnız məntiqi CPU nömrəsini (`CPU`), fiziki nüvəni (`CORE`), soket nömrəsini (`SOCKET`) və NUMA düyününü (`NODE`) göstərir.

**Nümunə çıxış:**
```text
CPU CORE SOCKET NODE
  0    0      0    0
  1    0      0    0
```

**Praktik yoxlama:** Lab terminalında `nproc --all` yazaraq sistemə ayrılmış prosessor sayını yoxlayın.

<!-- section:subtopic-ram -->
## 2. RAM (Əməli Yaddaş)

**RAM (Random Access Memory)** işləyən proqramların kodunu və dəyişənlərini saxlayan uçucu (volatile) yaddaşdır. CPU birbaşa diskdən kod icra etmir; əvvəlcə proqram diskdən RAM-a yüklənir. RAM dolduqda əməliyyat sistemi **Swap (dəyişdirmə sahəsi)** adlı disk bölməsindən istifadə edir ki, bu da performansı kəskin azaldır.

### Əmr nümunəsi və parametrlərin izahı

```bash
free -h -w
```
- `free`: Sistemdəki fiziki RAM və Swap yaddaşının istifadəsini göstərir.
- `-h` (`--human`): Baytları insan oxuya bilən vahidlərə (`Mi`, `Gi`) çevirir.
- `-w` (`--wide`): `buffers` və `cache` sütunlarını birləşdirmək əvəzinə ayrı göstərir.

**Nümunə çıxış:**
```text
               total        used        free      shared     buffers       cache   available
Mem:           256Mi        42Mi       180Mi       1.0Mi       4.0Mi        30Mi       210Mi
Swap:             0B          0B          0B
```

**Praktik yoxlama:** `/proc/meminfo` faylından `MemTotal` və `MemAvailable` sətirlərini oxuyun (`grep -E 'MemTotal|MemAvailable' /proc/meminfo`).

<!-- section:subtopic-disk -->
## 3. Disk və SSD (Daimi Yaddaş)

**HDD (Hard Disk Drive)** mexaniki maqnit lövhələrdən, **SSD (Solid State Drive)** və **NVMe** isə yarımkeçirici flash yaddaş hüceyrələrindən istifadə edir. Forensika (Forensics) baxımından diskdə silinmiş fayllar dərhal fiziki olaraq sıfırlanmır — yalnız fayl sistemindəki indeks qeydi silinir (SSD-də TRIM aktiv deyilsə).

### Əmr nümunəsi və parametrlərin izahı

```bash
df -hT /workspace
```
- `df` (`disk free`): Qoşulmuş fayl sistemlərinin doluluğunu göstərir.
- `-h`: Ölçüləri `K`, `M`, `G` vahidində göstərir.
- `-T` (`--print-type`): Fayl sisteminin tipini (`ext4`, `overlay`, `tmpfs`) çap edir.
- `/workspace`: Yalnız bu qovluğun yerləşdiyi fayl sistemini yoxlayır.

**Nümunə çıxış:**
```text
Filesystem     Type     Size  Used Avail Use% Mounted on
overlay        overlay   50G   12G   36G  25% /workspace
```

**Praktik yoxlama:** `lsblk -o NAME,SIZE,TYPE,MOUNTPOINT` ilə blok qurğularını yoxlayın.

<!-- section:subtopic-io -->
## 4. Giriş-Çıxış (I/O — Input/Output)

Bütün xarici qurğular və şəbəkə interfeysləri sistemlə **kəsilmələr (Interrupts)** və **DMA (Direct Memory Access)** vasitəsilə ünsiyyət qurur. Linux-da standart axınlar (Standard Streams) da I/O modelinə əsaslanır: `stdin` (0 — giriş), `stdout` (1 — normal çıxış), `stderr` (2 — xəta çıxışı).

### Əmr nümunəsi və parametrlərin izahı

```bash
ls /yoxdur 1>/tmp/out.txt 2>/tmp/err.txt
```
- `1>/tmp/out.txt`: Standart çıxışı (`fd 1`) `/tmp/out.txt` faylına yönləndirir.
- `2>/tmp/err.txt`: Xəta çıxışını (`fd 2`) `/tmp/err.txt` faylına yönləndirir.

**Nümunə çıxış (`/tmp/err.txt`):**
```text
ls: cannot access '/yoxdur': No such file or directory
```

**Praktik yoxlama:** `cat /proc/interrupts | head -n 5` ilə sistem kəsilmə sayğaclarına baxın.

<!-- section:subtopic-bits -->
## 5. Bit və Bayt (Bits and Bytes)

Kompüterdə ən kiçik məlumat vahidi **bit (0 və ya 1)** adlanır. **8 bit = 1 bayt (byte)** təşkil edir və 1 bayt 0-dan 255-ə qədər ($2^8 = 256$) dəyər ala bilir. Böyük ölçülər iki fərqli standartla hesablanır: onluq (**KB/MB/GB**, 1000 əsaslı) və ikilik (**KiB/MiB/GiB**, 1024 əsaslı).

### Əmr nümunəsi və parametrlərin izahı

```bash
python3 -c "b = b'AZ'; print(len(b), [bin(x) for x in b])"
```
- `-c`: Python kodunu birbaşa əmr sətrindən icra edir.
- `b'AZ'`: 2 baytlıq bayt massivi yaradır.
- `bin(x)`: Hər baytı ikilik (`0b...`) formaya çevirir.

**Nümunə çıxış:**
```text
2 ['0b1000001', '0b1011010']
```

**Praktik yoxlama:** `printf 'A' | wc -c` əmrinin neçə bayt qaytardığını yoxlayın.

<!-- section:subtopic-process -->
## 6. Proses İcrası (Process Execution)

Proqram diskdə passiv fayldır; RAM-a yüklənib CPU-da icra olunmağa başlayanda **proses (Process)** adlanır. Hər prosesin unikal **PID (Process ID)** identifikatoru, valideyn prosesi (**PPID**), virtual ünvan fəzası və açıq fayl deskriptorları (**File Descriptors**) var.

### Əmr nümunəsi və parametrlərin izahı

```bash
ps -eo pid,ppid,comm,%mem,%cpu --sort=-%mem | head -n 5
```
- `ps`: Aktiv proseslərin anlıq siyahısını verir.
- `-e`: Sistemdəki bütün prosesləri seçir.
- `-o pid,ppid,comm,%mem,%cpu`: Çıxış sütunlarını təyin edir.
- `--sort=-%mem`: Yaddaş istifadəsinə görə azalan sıra ilə düzür.

**Nümunə çıxış:**
```text
    PID    PPID COMMAND         %MEM %CPU
      1       0 sleep            0.1  0.0
     14       1 bash             0.5  0.0
```

**Praktik yoxlama:** `ps -p $$ -o pid,ppid,cmd` yazaraq cari shell prosesinizin PID və PPID dəyərini görün.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`df` boş yer göstərir, amma fayl yaradılmır:** İnternet/disk inode-ları tükənmiş ola bilər — `df -i` ilə inode istifadəsini yoxlayın.
2. **Proqram "Killed" mesajı ilə dayanır:** Sistemdə RAM tükəndikdə Linux **OOM Killer (Out-Of-Memory Killer)** prosesi dayandırır (`dmesg | grep -i oom` və ya konteyner limitləri).
3. **1 GB fayl niyə 931 MiB görünür:** İstehsalçılar 1000-lik (GB), əməliyyat sistemləri isə çox vaxt 1024-lük (GiB) hesablayır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Hücumçular parolları və sessiya açarlarını əldə etmək üçün RAM-dan yaddaş töküntüsü (memory dump) alır, zərərli prosesləri etibarlı `PPID` altında gizlədir (masquerading) və ya gizli I/O kanalları ilə məlumat sızdırır.
- **Aşkarlama (Blue Team):** Şübhəli valideyn-övlad proses əlaqələrinin (`ps`, Sysmon/auditd) monitorinqi, yüksək RAM/CPU istifadəsinə nəzarət və `/proc/<pid>/maps` analizləri ilə yaddaş inyeksiyasını aşkar etmək mümkündür.
- **Müdafiə (Hardening):** Konteynerlərdə `mem_limit`, `cpu_limit`, `pids_limit` kvotaları tətbiq etmək, RAM sızmalarının qarşısını almaq üçün tam disk şifrələməsi (LUKS) və `ptrace` məhdudiyyəti (`kernel.yama.ptrace_scope`) istifadə etmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/hardware_audit/` qovluğunda sistem məlumatını toplayan bir hesabat faylı (`/workspace/report.json`) yaradın (`cpu_count`, `mem_total_kb`, `root_fs_type`, `current_pid`).
- **CTF:** `/lab/secret_hw_report.txt` faylında gizli aparat hesabatı və kodlanmış flag hissəsi var. Məlumatı oxuyun və `verify.py` ilə həlli yoxlayın.
- **İpucu siyasəti:**
  1. Alt mövzuya baxın: **CPU, RAM və Proses icrası** bölmələri.
  2. Alət: `lscpu`, `/proc/meminfo`, `df -T` və `python3`.
  3. Addım: `/workspace/report.json` faylını düzgün açarlarla yaradıb `python3 /lab/verify.py` icra edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- CPU təlimatları Fetch-Decode-Execute dövrü ilə icra edir, RAM uçucu işçi yaddaşdır, Disk isə daimi saxlama yeridir.
- Hər prosesin PID/PPID kimliyi, yaddaş fəzası və standart I/O axınları (`0`, `1`, `2`) var.
- **Rəsmi mənbələr:**
  - Linux `man7.org`: `proc(5)`, `lscpu(1)`, `ps(1)`, `df(1)`, `free(1)`
  - Intel & AMD Architecture Manuals; Linux Kernel Memory Management Documentation
- **Yoxlanma tarixi:** `2026-12-24`

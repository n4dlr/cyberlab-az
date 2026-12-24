---
code: M00-L03
slug: m00-l03-boot-prosesi-ve-firmware
title: "Boot prosesi və firmware"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M00
module_slug: computer-and-virtualization
module_title: "Kompüter və virtualizasiya"
module_position: 1
phase: 1
difficulty: 1
est_minutes: 50
version: 1
status: published
prerequisites:
  - M00-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kompüterin güc düyməsini basdığınız andan login ekranı görünənə qədər arxa planda ciddi bir etibar zənciri (Chain of Trust) işləyir. Əməliyyat sistemi (OS) hələ RAM-da olmadığı üçün ilk olaraq anakart üzərindəki **Firmware** işə düşür, aparatı yoxlayır, diskin bölmə cədvəlini (**MBR / GPT**) oxuyur, **Bootloader**-i işə salır, o da **Kernel** və ilk istifadəçi prosesi olan **`init` (PID 1)**-i başladır. Kibertəhlükəsizlikdə firmware və boot mərhələsini ələ keçirən hücumçu (Bootkit/Rootkit) bütün OS müdafiəsindən gizlənə bilər.

### Gündəlik həyatdan bənzətmə (Analogy)

Boot prosesini **təyyarənin uçuşqabağı yoxlamasına** bənzədin:
1. **Firmware (BIOS/UEFI):** Pilotun mühərrikləri və cihazları yoxlaması (POST).
2. **Secure Boot:** Təyyarəyə yalnız rəsmi möhürlü uçuş proqramının yüklənməsinə icazə verən təhlükəsizlik yoxlaması.
3. **MBR / GPT:** Yük bölmələrinin siyahısı (hansı anbarda nə yerləşir).
4. **Bootloader (GRUB):** Uçuş-enmə zolağına çıxış komandası — hansı OS kernelinin qaldırılacağını seçir.
5. **Kernel və `init` (PID 1):** Kapitan və ekipaj — bütün xidmətləri (servisləri) növbə ilə işə salır.

### Boot Zənciri Diaqramı

```text
[Güc / Power On]
       |
       v
[Firmware: BIOS / UEFI] --(Secure Boot imza yoxlaması)--> Etibarlıdır?
       |                                                       | Bəli
       v                                                       v
[Disk Cədvəli: MBR və ya GPT] ---> [Bootloader: GRUB / systemd-boot]
                                            |
                                            v
                                  [Linux Kernel (vmlinuz) + initramfs]
                                            |
                                            v
                                  [PID 1: init / systemd] ---> [Servislər & Login]
```

<!-- section:subtopic-bios -->
## 1. BIOS (Basic Input/Output System)

**BIOS** ənənəvi 16-bitlik firmware standartıdır. Sistem açılanda **POST (Power-On Self-Test)** aparır, sonra diskin ilk 512 baytlıq sektorunu (MBR) oxuyub icra edir. BIOS kriptoqrafik imza yoxlaması aparmır və 2 TB-dan böyük diskləri MBR ilə tam dəstəkləmir.

### Əmr nümunəsi və parametrlərin izahı

```bash
qemu-system-x86_64 -nographic -no-reboot -m 128M -kernel /boot/vmlinuz -append "console=ttyS0"
```
- `qemu-system-x86_64`: x86_64 arxitekturalı virtual maşın emulyatoru/hipervizoru.
- `-nographic`: Qrafik pəncərə açmadan serial konsolu terminalda göstərir.
- `-no-reboot`: Sistem dayandıqda yenidən başlatmadan çıxır.
- `-m 128M`: Virtual maşına 128 MiB RAM ayırır.
- `-kernel` / `-append`: Test üçün kerneli birbaşa yükləyib serial konsol parametrini ötürür.

**Praktik yoxlama:** Labda `/sys/firmware/efi` qovluğunun olub-olmadığını yoxlayaraq mühitin BIOS yoxsa UEFI ilə açıldığını müəyyən edin (`test -d /sys/firmware/efi && echo UEFI || echo BIOS`).

<!-- section:subtopic-uefi -->
## 2. UEFI (Unified Extensible Firmware Interface)

**UEFI** BIOS-u əvəz edən müasir 32/64-bitlik firmware interfeysidir. Diskdə xüsusi **ESP (EFI System Partition)** bölməsindən (adətən FAT32 formatında `/boot/efi`) `.efi` proqramlarını birbaşa oxuyur, qrafik menyular, şəbəkə boot-u və böyük diskləri (GPT) dəstəkləyir.

### Əmr nümunəsi və parametrlərin izahı

```bash
ls -la /sys/firmware/efi/efivars 2>/dev/null | head -n 5
```
- `/sys/firmware/efi/efivars`: UEFI dəyişənlərinin (BootOrder, SecureBoot və s.) Linux kernelinə təqdim edildiyi interfeys.
- `2>/dev/null`: UEFI olmayan konteyner/BIOS mühitində xəta mesajını gizlədir.

**Nümunə çıxış (UEFI sistemdə):**
```text
total 0
-rw-r--r-- 1 root root 5 Dec 24 10:00 SecureBoot-8be4df61-93ca-11d2-aa0d-00e098032b8c
```

**Praktik yoxlama:** UEFI mühitində `efibootmgr -v` əmrinin boot sırasını necə göstərdiyini araşdırın.

<!-- section:subtopic-secureboot -->
## 3. Secure Boot (Təhlükəsiz Yükləmə)

**Secure Boot** UEFI-nin təhlükəsizlik mexanizmidir. Firmware daxilində etibarlı kök sertifikatlar (**PK**, **KEK**, **db**) və qadağan olunmuş imzalar siyahısı (**dbx**) saxlanır. Yalnız `db` açarları ilə imzalanmış və `dbx`-də bloklanmamış bootloader (məs. `shimx64.efi` -> `grubx64.efi`) və kernel yüklənə bilər.

### Əmr nümunəsi və parametrlərin izahı

```bash
mokutil --sb-state
```
- `mokutil`: Machine Owner Key (MOK) və Secure Boot vəziyyətini idarə edən Linux aləti.
- `--sb-state`: Secure Boot-un aktiv (`SecureBoot enabled`) və ya söndürülmüş (`SecureBoot disabled`) olduğunu göstərir.

**Nümunə çıxış:**
```text
SecureBoot enabled
```

**Praktik yoxlama:** Labda `/lab/boot_sim.json` faylında `pk`, `db`, `dbx` açar siyasətini yoxlayın.

<!-- section:subtopic-mbr -->
## 4. MBR (Master Boot Record)

**MBR** diskin tam **0-cı sektorunda (ilk 512 bayt)** yerləşir:
- İlk `446` bayt: Bootstrap kodu
- Növbəti `64` bayt: Maksimum **4 əsas bölmə (Primary Partition)** cədvəli (hər biri 16 bayt)
- Son `2` bayt: Sehrli imza (`0x55 0xAA`)

### Əmr nümunəsi və parametrlərin izahı

```bash
xxd -s 510 -l 2 /workspace/disk.img
```
- `xxd`: İkili faylı hex formatında göstərir.
- `-s 510`: Faylın 510-cu baytına keçir (`offset`).
- `-l 2`: Yalnız 2 bayt oxuyur (MBR imzası `55aa` olmalıdır).

**Nümunə çıxış:**
```text
000001fe: 55aa                                     U.
```

**Praktik yoxlama:** `qemu-img create -f raw /workspace/test_mbr.img 10M` və `sfdisk` ilə MBR bölməsi yaradaraq son 2 baytı `xxd` ilə oxuyun.

<!-- section:subtopic-gpt -->
## 5. GPT (GUID Partition Table)

**GPT** UEFI ilə birlikdə işləyən müasir bölmə cədvəlidir. 2 TB limitini aşır, 128-ə qədər bölmə dəstəkləyir, diskin həm əvvəlində, həm də sonunda ehtiyat başlıq saxlayır və bütövlüyü **CRC32** ilə yoxlayır.

### Əmr nümunəsi və parametrlərin izahı

```bash
sfdisk -l /workspace/gpt_disk.img
```
- `sfdisk`: Disk bölmə cədvəllərini yaratmaq və yoxlamaq üçün utilit.
- `-l`: Diskdəki bölmə cədvəlinin tipini (`dos` = MBR, `gpt` = GPT) və bölmələri çap edir.

**Nümunə çıxış:**
```text
Disklabel type: gpt
Device                   Start   End Sectors  Size Type
/workspace/gpt_disk.img1  2048  4095    2048    1M EFI System
```

**Praktik yoxlama:** `qemu-img info /workspace/gpt_disk.img` ilə disk imicinin formatını və virtual ölçüsünü yoxlayın.

<!-- section:subtopic-bootloader -->
## 6. Bootloader (GRUB2)

**Bootloader** (Linux-da adətən **GRUB2**) əməliyyat sisteminin kernelini (`vmlinuz`) və ilkin RAM diskini (`initramfs`) yaddaşa yükləyir, kernelə komanda sətri parametrləri (`ro`, `quiet`, `root=...`) ötürür.

### Əmr nümunəsi və parametrlərin izahı

```bash
grep -E '^(GRUB_DEFAULT|GRUB_TIMEOUT|GRUB_CMDLINE_LINUX)=' /etc/default/grub 2>/dev/null || echo "Nümunə: GRUB_TIMEOUT=5"
```
- `GRUB_TIMEOUT`: İstifadəçiyə seçim üçün verilən saniyə sayı.
- `GRUB_CMDLINE_LINUX`: Kernelə ötürülən əlavə parametrlər (məs. `apparmor=1`).

**Praktik yoxlama:** Bootloader menyu parolunun (`GRUB password`) olmaması fiziki girişdə `init=/bin/sh` ilə root əldə etməyə imkan verdiyini qeyd edin.

<!-- section:subtopic-init -->
## 7. `init` (PID 1 — Sistemin Başladılması)

Kernel yüklənib kök fayl sistemini (`/` — rootfs) qoşduqdan sonra ilk istifadəçi fəzası prosesini — **`PID 1`**-i başladır. Müasir Linux paylamalarında bu proses **`systemd`** (bəzi konteyner və yüngül sistemlərdə `openrc` və ya birbaşa entrypoint) olur. `PID 1` bütün digər servisləri işə salır və yetim prosesləri toplayır.

### Əmr nümunəsi və parametrlərin izahı

```bash
ps -p 1 -o pid,ppid,user,comm
```
- `-p 1`: Yalnız PID=1 olan prosesi seçir.
- `-o pid,ppid,user,comm`: PID, PPID (həmişə 0), sahibi və əmr adını göstərir.

**Nümunə çıxış:**
```text
    PID    PPID USER     COMMAND
      1       0 root     systemd
```

**Praktik yoxlama:** Konteynerdə `ps -p 1 -o pid,comm` icra edərək konteynerdə `PID 1`-in niyə VM-dən fərqləndiyini müşahidə edin.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`No bootable device` xətası:** UEFI rejimində MBR-only disk (və ya əksinə Legacy BIOS-da yalnız ESP/GPT) qoşulmuş ola bilər.
2. **Secure Boot imzalanmamış modul xətası:** Xarici kernel modulu (məs. VirtualBox/GPU driver) MOK açarı ilə imzalanmadıqda yüklənmir.
3. **`Kernel panic: VFS: Unable to mount root fs`:** `initramfs` içində disk kontroller sürücüsü yoxdur və ya `root=UUID=...` yanlış göstərilib.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Fiziki girişdə GRUB-da `init=/bin/bash` əlavə edərək parolsuz root shell almaq, köhnə imzalı bootloader-lərlə (BlackLotus / `dbx` yenilənməmiş sistemlər) Secure Boot-dan yayınmaq və ya MBR/UEFI NVRAM bootkit yazmaq.
- **Aşkarlama (Blue Team):** **TPM Measured Boot** (PCR registrlərinin yoxlanması), UEFI `dbx` siyahısının audit edilməsi, `/boot` və ESP bölməsində fayl bütövlüyü monitorinqi (AIDE/FIM) və boot loglarında (`journalctl -b`) naməlum kernel parametrlərinin izlənməsi.
- **Müdafiə (Hardening):** UEFI şifrəsi təyin etmək, **Secure Boot** aktiv saxlamaq və `dbx` yeniləmələrini yükləmək, GRUB redaktəsini parol ilə kilidləmək (`grub-mkpasswd-pbkdf2`), LUKS2 tam disk şifrələməsini TPM2 ilə bağlamaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `qemu-img` və `sfdisk` ilə GPT disk imici (`/workspace/boot_lab.img`) yaradın, ilk sektorların GPT imzasını (`EFI PART`) doğrulayın.
- **CTF:** `/lab/boot_trace.log` faylında boot mərhələlərinin serial konsol qeydləri və gizli firmware anomaliyası (flag hissəsi) yerləşir. Analiz nəticəsini `/workspace/boot_audit.json` faylına yazın və `verify.py` ilə yoxlayın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Boot ardıcıllığı: **Firmware (BIOS/UEFI) -> Bölmə Cədvəli (MBR/GPT) -> Bootloader (GRUB) -> Kernel -> PID 1 (`init`/`systemd`)**.
- Secure Boot imza zəncirini qoruyur; TPM ölçmələri dəyişiklikləri aşkarlayır.
- **Rəsmi mənbələr:** UEFI Specification (uefi.org), GNU GRUB Manual, QEMU Documentation (`qemu-img(1)`), Linux Kernel `init` sənədləri.
- **Yoxlanma tarixi:** `2026-12-24`

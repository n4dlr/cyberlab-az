---
code: M00-L04
slug: m00-l04-virtualizasiya
title: "Virtualizasiya"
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
  - M00-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Virtualizasiya (Virtualization)** bir fiziki kompüterin CPU, RAM, disk və şəbəkə resurslarını bölərək eyni anda bir neçə təcrid olunmuş **Virtual Maşın (VM)** işlətmək texnologiyasıdır. Kibertəhlükəsizlikdə zərərli proqram analizi, sızma testləri (Pentest) və Active Directory laboratoriyaları məhz VM və ya konteyner izolyasiyası içində aparılır ki, host sistemi zədələnməsin.

### Gündəlik həyatdan bənzətmə (Analogy)

Fiziki serveri **böyük bir yaşayış binasına** bənzədin:
- **Hipervizor (Hypervisor):** Binanın idarəetmə və təhlükəsizlik sistemidir — hər mənzilə su, işıq və ayrıca qapı verir.
- **VM-lər:** Hər biri öz açarına, mebelinə (öz Əməliyyat Sisteminə) sahib təcrid olunmuş mənzillərdir.
- **Snapshot (Anlıq görüntü):** Mənzilin fotoşəklini çəkib, otaq dağıldıqda bir düymə ilə əvvəlki təmiz vəziyyətinə qaytarmaqdır.

### Hipervizor və Şəbəkə Arxitekturası Diaqramı

```text
+---------------------------------------------------------------+
|                 Fiziki Host (CPU VT-x / RAM / NIC)            |
|  +------------------------+      +-------------------------+  |
|  | VM-1 (Linux Qonaq OS)  |      | VM-2 (Analiz Lab VM)    |  |
|  | [Öz Kerneli + Disk]    |      | [Öz Kerneli + Snapshot] |  |
|  +-----------+------------+      +------------+------------+  |
|              | vNIC (NAT)                     | vNIC (Internal)|
|              v                                v               |
|    [Virtual Switch / Bridge] <---(İzolyasiyalı Şəbəkə)        |
|              | (NAT ilə çıxış, əgər icazəlidirsə)             |
|              v                                                |
|         [Fiziki NIC] ---> Şəbəkə                              |
+---------------------------------------------------------------+
```

<!-- section:subtopic-hypervisor -->
## 1. Hipervizor Tipləri (Type 1 vs Type 2)

- **Type 1 (Bare-metal):** Birbaşa aparat üzərində işləyir, arada host OS yoxdur (məs. **KVM**, **Proxmox VE**, **ESXi**). Yüksək performans və təhlükəsizlik verir.
- **Type 2 (Hosted):** Mövcud Windows/Linux/macOS üzərində tətbiq kimi işləyir (məs. **VirtualBox**, **VMware Workstation**).

### Əmr nümunəsi və parametrlərin izahı

```bash
grep -E 'vmx|svm' /proc/cpuinfo | head -n 2
```
- `vmx`: Intel VT-x aparat virtualizasiya dəstəyini göstərir.
- `svm`: AMD-V aparat virtualizasiya dəstəyini göstərir.
- `head -n 2`: İlk 2 uyğun sətri çap edir.

**Nümunə çıxış:**
```text
flags : fpu vme de ... vmx ...
```

**Praktik yoxlama:** `ls -l /dev/kvm 2>/dev/null` ilə kernel KVM cihazının mövcudluğunu yoxlayın.

<!-- section:subtopic-vm -->
## 2. Virtual Maşın (VM) və Konteyner Fərqi

- **VM:** Hər VM öz tam kernelinə və virtual aparatına (`q35`, `virtio`) malikdir; izolyasiya aparat səviyyəsindədir (VT-x/EPT).
- **Konteyner (Docker):** Bütün konteynerlər **host Linux kernelini paylaşır**, təcrid etmə `namespaces` və `cgroups` ilə aparılır. Buna görə kernel istismarı və ya Windows/AD labları VM-də işlədilir.

### Əmr nümunəsi və parametrlərin izahı

```bash
qemu-img create -f qcow2 /workspace/vm_base.qcow2 2G
```
- `qemu-img create`: Yeni virtual disk imici yaradır.
- `-f qcow2`: QEMU Copy-On-Write v2 formatı — yalnız yazılan bloklar qədər fiziki yer tutur və **snapshot** dəstəkləyir.
- `2G`: Virtual diskin maksimum ölçüsü (2 GiB).

**Nümunə çıxış:**
```text
Formatting '/workspace/vm_base.qcow2', fmt=qcow2 cluster_size=65536 extended_l2=off compression_type=zlib size=2147483648 ...
```

**Praktik yoxlama:** `ls -lh /workspace/vm_base.qcow2` yazaraq 2G virtual diskin diskdə cəmi ~193 KB yer tutduğunu görün (thin provisioning).

<!-- section:subtopic-snapshot -->
## 3. Snapshot və Backing File

**Snapshot** VM-in diskinin və ya yaddaşının müəyyən andakı vəziyyətini saxlayır. Malware analizindən əvvəl `clean` snapshot götürülür, analiz bitdikdən sonra bir əmrlə təmiz vəziyyətə qayıdılır (`revert`). **Backing file** yanaşması ilə baza disk read-only qalır, hər tələbənin dəyişikliyi kiçik overlay faylına yazılır.

### Əmr nümunəsi və parametrlərin izahı

```bash
qemu-img create -f qcow2 -b /workspace/vm_base.qcow2 -F qcow2 /workspace/vm_overlay.qcow2
```
- `-b /workspace/vm_base.qcow2`: Baza (backing) disk imicini göstərir.
- `-F qcow2`: Baza diskinin formatını açıq təyin edir (təhlükəsizlik üçün məcburidir — format guessing hücumunun qarşısını alır!).

**Nümunə çıxış:**
```text
Formatting '/workspace/vm_overlay.qcow2', fmt=qcow2 size=2147483648 backing_file=/workspace/vm_base.qcow2 backing_fmt=qcow2 ...
```

**Praktik yoxlama:** `qemu-img info --backing-chain /workspace/vm_overlay.qcow2` əmri ilə əsas və overlay zəncirini yoxlayın.

<!-- section:subtopic-vnet -->
## 4. Virtual Şəbəkə (Virtual Networking)

Virtual şəbəkə rejimləri laboratoriya təhlükəsizliyinin əsasını təşkil edir:
- **Host-Only / Internal (Isolated):** VM-lər yalnız öz aralarında danışır; internetə və ya host LAN-a çıxış yoxdur. CTF/Malware labları üçün ən təhlükəsiz rejimdir.
- **NAT / Bridge:** Xarici şəbəkə ilə əlaqə yaradır.

### Əmr nümunəsi və parametrlərin izahı

```bash
ip -br addr show
```
- `ip`: Linux şəbəkə interfeyslərini və marşrutlarını idarə edən müasir utilit.
- `-br` (`-brief`): Hər interfeysi bir yığcam sətirdə göstərir.
- `addr show`: IP ünvanlarını siyahılayır.

**Nümunə çıxış:**
```text
lo               UNKNOWN        127.0.0.1/8 ::1/128
```

**Praktik yoxlama:** `ip route show` yazaraq izolyasiyalı konteynerdə default gateway-in (internet marşrutunun) olub-olmadığını yoxlayın.

<!-- section:subtopic-nat-bridge -->
## 5. NAT və Bridge Fərqi

- **NAT (Network Address Translation):** VM özəl virtual şəbəkədə (`10.0.2.15`) oturur; xarici sorğular hostun IP-si adından çıxır. Xaricdən VM-ə birbaşa giriş bağlanır (port forwarding olmadan).
- **Bridge:** VM fiziki şəbəkə kartına birbaşa qoşulur və router/DHCP-dən fiziki LAN IP-si alır. **Risk:** Zəif lab VM-i Bridge rejimində qalsa, ofis/ev şəbəkənizdəki hər kəs ona çata bilər və əksinə!

### Əmr nümunəsi və parametrlərin izahı

```bash
cat <<'EOF' > /workspace/net_compare.txt
NAT: outbound translation, inbound blocked by default
BRIDGE: direct L2 access to physical LAN (high risk for vulnerable labs)
INTERNAL: isolated L2 segment, zero internet/LAN access
EOF
```
- `cat <<'EOF'`: Dəyişən genişləndirməsi olmadan mətni fayla yazır (`here-document`).

**Praktik yoxlama:** Zəif CTF hədəfi üçün niyə `INTERNAL` rejiminin seçilməli olduğunu əsaslandırın.

<!-- section:subtopic-resources -->
## 6. Resurs Bölgüsü (Resource Allocation)

Overcommitment (fiziki resursdan artıq vCPU/RAM təyin etmək) nəzarətsiz edildikdə host donur. Hər VM və konteyner üçün sərt limitlər (`vCPU`, `RAM`, `disk IOPS`, `PID`) qoyulmalıdır.

### Əmr nümunəsi və parametrlərin izahı

```bash
cat /sys/fs/cgroup/memory.max 2>/dev/null || echo "cgroup v2 limiti"
```
- `/sys/fs/cgroup/memory.max`: Linux cgroups v2 altında cari konteynerə ayrılmış maksimum RAM limitini (baytlarla) göstərir.

**Nümunə çıxış:**
```text
268435456
```

**Praktik yoxlama:** `268435456 / 1024 / 1024` hesablayaraq limitin tam `256 MiB` olduğunu təsdiqləyin.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`Could not access KVM kernel module`:** Hostda VT-x/AMD-V BIOS-da söndürülüb və ya Nested Virtualization aktiv deyil; müvəqqəti olaraq proqram emulyasiyası (TCG) işləyir, amma yavaş olur.
2. **Overlay diski açılmır:** `backing_file` köçürülüb və ya silinib — baza imic heç vaxt dəyişdirilməməlidir.
3. **Lab VM internetə çıxa bilir:** Şəbəkə rejimi səhvən `Bridge` və ya `NAT` qoyulub; `internal` izolyasiyasına keçirilməlidir.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Köhnə/zəif QEMU cihaz sürücülərində VM escape, `qemu-img` backing-file format təxmini (auto-detection) zəifliyi ilə host faylını oxumaq, Bridge rejimindəki labdan korporativ LAN-a sızmaq, və ya RAM snapshot fayllarından (`.vmem`) parol çıxarmaq.
- **Aşkarlama (Blue Team):** Hipervizor audit loglarında səhv şəbəkə profilini (`bridge`) aşkarlamaq, Docker `internal: true` qaydasını yoxlamaq, VM proseslərinin (`qemu-system-*`) resurs anomaliyalarını izləmək.
- **Müdafiə (Hardening):** Bütün lab şəbəkələrini `internal` / `isolated` saxlamaq, `qemu-img create`-də həmişə `-F` ilə formatı açıq göstərmək, disk/snapshot saxlanan sahələri şifrələmək və KVM/QEMU proseslərini minimum imtiyazla (seccomp/AppArmor/sVirt) işlətmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `qemu-img` ilə baza `qcow2` diski (`/workspace/vm_base.qcow2`) və ona `-F qcow2` ilə bağlı overlay diski (`/workspace/vm_overlay.qcow2`) yaradın.
- **CTF:** Yanlış konfiqurasiya edilmiş virtual şəbəkə profilini (`bridge`) təhlükəsiz `isolated_internal` profilinə çevirərək `/workspace/vm_lab.json` faylını düzəldin və `verify.py` ilə təsdiqləyin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Type 1 hipervizorlar (KVM/Proxmox) aparat üzərində, Type 2 (VirtualBox) host OS üzərində işləyir.
- `qcow2` + backing file + snapshot laboratoriyaları saniyələr içində sıfırlamağa imkan verir.
- Təhlükəsiz lablar `internal` şəbəkə və sərt cgroups/KVM resurs limitləri ilə işləməlidir.
- **Rəsmi mənbələr:** QEMU Disk Images Documentation, Linux Kernel KVM & cgroups v2 Documentation, Docker Network Isolation Docs.
- **Yoxlanma tarixi:** `2026-12-24`

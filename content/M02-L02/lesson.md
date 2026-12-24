---
code: M02-L02
slug: m02-l02-ipv4-subnetting-ipv6
title: "IPv4, subnetting, IPv6"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M02
module_slug: networking-fundamentals
module_title: "Şəbəkə"
module_position: 3
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M02-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**IP ünvanlaması və alt şəbəkələrə bölmə (Subnetting)** şəbəkəni kiçik, idarəolunan və təhlükəsiz seqmentlərə ayırmağın əsasıdır. Sızma testində Nmap skan aralığını (`/24` vs `/16`) düzgün təyin etmək, firewall qaydalarında yalnız lazım olan alt şəbəkəyə icazə vermək və IPv6-da gizli ünvan zəifliklərini tapmaq üçün CIDR, maska, broadcast, VLSM və IPv6 tiplərini bilməlisiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

IPv4 ünvanını **poçt indeksinə və ev nömrəsinə** bənzədin: `/24` prefiksi küçənin adını (Network ID), sonuncu oktet isə küçədəki ev nömrəsini (Host ID) göstərir. Küçəni kiçik döngələrə bölmək (**Subnetting**) qonşular arasında lazımsız səs-küyü və təhlükəni azaldır.

### CIDR və Subnet Bölgüsü Diaqramı

```text
192.168.10.0/24 (256 ünvan -> 254 istifadəyə yararlı host)
   ├── 192.168.10.0/25   (.0   - .127) : Şöbə A (126 host, Broadcast .127)
   └── 192.168.10.128/25 (.128 - .255) : Şöbə B (126 host, Broadcast .255)
```

<!-- section:subtopic-cidr -->
## 1. CIDR (Classless Inter-Domain Routing)

`/24`, `/26`, `/16` kimi prefiks ünvanın ilk neçə bitinin **Şəbəkə (Network)** hissəsinə aid olduğunu göstərir. Qalan `32 - prefix` bit isə hostlara ayrılır ($2^{32-p} - 2$ istifadəyə yararlı host).

```bash
python3 -c "import ipaddress; n=ipaddress.ip_network('10.20.0.0/26'); print(n.netmask, n.broadcast_address, n.num_addresses-2)"
```
- `ipaddress.ip_network`: CIDR şəbəkəsini hesablayır.
- `num_addresses - 2`: Şəbəkə ID və Broadcast ünvanı çıxıldıqdan sonra qalan host sayı (`62`).

**Nümunə çıxış:**
```text
255.255.255.192 10.20.0.63 62
```
**Praktik yoxlama:** `/27` şəbəkəsində neçə istifadəyə yararlı host olduğunu hesablayın (`30`).

<!-- section:subtopic-mask -->
## 2. Şəbəkə Maskası (Subnet Mask)

Maska bitlərlə hansı hissənin şəbəkə (`1`), hansının host (`0`) olduğunu göstərir: `/24` = `255.255.255.0`, `/25` = `255.255.255.128`, `/26` = `255.255.255.192`. IP ilə maska arasında bitwise `AND` əməliyyatı şəbəkə ünvanını verir.

```bash
python3 -c "import ipaddress; i=ipaddress.ip_interface('172.16.5.42/255.255.255.240'); print(i.network)"
```
**Nümunə çıxış:** `172.16.5.32/28`.

<!-- section:subtopic-broadcast -->
## 3. Şəbəkə və Broadcast Ünvanları

Hər IPv4 alt şəbəkəsində **ilk ünvan** (bütün host bitləri `0`) şəbəkənin öz adı, **son ünvan** (bütün host bitləri `1`) isə bütün hostlara yayımlanan **Broadcast** ünvanıdır.

```bash
python3 -c "import ipaddress; n=ipaddress.ip_network('192.168.1.64/26'); print('Net:', n.network_address, 'Bcast:', n.broadcast_address)"
```
**Praktik yoxlama:** `192.168.1.64/26` üçün ilk və son istifadəyə yararlı hostları (`.65` və `.126`) yoxlayın.

<!-- section:subtopic-private -->
## 4. Private IPv4 Diapazonları (RFC 1918)

İnternetdə marşrutlanmayan daxili özəl diapazonlar:
- `10.0.0.0/8` (`10.0.0.0 – 10.255.255.255`)
- `172.16.0.0/12` (`172.16.0.0 – 172.31.255.255`)
- `192.168.0.0/16` (`192.168.0.0 – 192.168.255.255`)
- `169.254.0.0/16` (Link-local / Cloud Metadata!)

```bash
python3 -c "import ipaddress; print(ipaddress.ip_address('172.20.1.5').is_private)"
```

<!-- section:subtopic-vlsm -->
## 5. VLSM (Variable Length Subnet Masking)

Eyni əsas şəbəkəni bərabər hissələrə yox, tələbata uyğun müxtəlif ölçülü alt şəbəkələrə bölməkdir (məs. serverlər üçün `/26`, point-to-point router bağlantısı üçün `/30` — yalnız 2 host).

```bash
python3 -c "import ipaddress; n=ipaddress.ip_network('10.0.0.0/24'); print([str(s) for s in n.subnets(new_prefix=26)])"
```

<!-- section:subtopic-ipv6 -->
## 6. IPv6 Ünvan Tipləri

IPv6 **128-bit** uzunluğundadır (8 ədəd 16-bit hex blok):
- **Global Unicast (`2000::/3`):** İctimai internet ünvanı.
- **Unique Local (`fc00::/7`, praktiki `fd00::/8`):** RFC 1918 özəl IPv4-ün qarşılığı.
- **Link-Local (`fe80::/10`):** Yalnız lokal seqmentdə işləyir, avtomatik yaranır.
- **Loopback (`::1`):** IPv4 `127.0.0.1` qarşılığı.

```bash
ip -6 addr show scope link 2>/dev/null || echo "IPv6 link-local: fe80::/10"
```

<!-- section:subtopic-slaac -->
## 7. SLAAC (Stateless Address Autoconfiguration)

IPv6-da hostlar DHCP serveri olmadan router-in **RA (Router Advertisement)** mesajından şəbəkə prefiksini (`/64`) alır və öz MAC ünvanından (və ya məxfilik uzantısı ilə təsadüfi) 64-bitlik **Interface ID** yaradaraq ünvanlanır.

```text
Router RA (Prefix: 2001:db8:1::/64) ---> Host (fe80::...) ---> Avtomatik IP: 2001:db8:1::<random>
```

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Hostun IP-si `.127` qoyulub və əlaqə kəsilir:** `/25` şəbəkəsində `.127` broadcast ünvanıdır, hosta verilə bilməz.
2. **`172.32.0.1` private hesab edilir:** Xeyr! RFC 1918 yalnız `172.16.0.0 – 172.31.255.255` (`/12`) aralığını əhatə edir.
3. **IPv6 ping işləmir (`ping6 fe80::1`):** Link-local ünvanlarda mütləq çıxış interfeysi (`%eth0`) göstərilməlidir.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Böyük şəbəkə maskaları (`/16`) olan LAN-da ARP/LLMNR/Broadcast zəhərləməsi; **IPv6 RA Spoofing** (saxta Router Advertisement göndərib SLAAC ilə bütün trafiki özündən keçirmək); SSRF ilə `169.254.169.254` (link-local cloud metadata) oxumaq.
- **Aşkarlama (Blue Team):** Şəbəkədə naməlum IPv6 Router Advertisement paketlərini (`tshark` ICMPv6 type 134), skan edilən geniş alt şəbəkə trafikini izləmək.
- **Müdafiə (Hardening):** Kiçik seqmentlər (VLSM), switch-də **RA Guard** (saxta IPv6 RA bloklama), istifadə olunmursa IPv6 RA qəbulunu məhdudlaşdırmaq, firewall-da `169.254.0.0/16` çıxışını bağlamaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `10.42.8.0/24` şəbəkəsini 4 bərabər `/26` alt şəbəkəsinə bölün və `/workspace/subnet_plan.json` faylına yazın.
- **CTF:** `/lab/fixtures/hosts_targets.json` siyahısındakı hostlardan `10.42.8.128/26` alt şəbəkəsinə düşən tək gizli hostun `flag` dəyərini çıxarıb `subnet_plan.json`-a əlavə edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- CIDR və maska şəbəkə/host bitlərini ayırır; RFC 1918 (`10/8`, `172.16/12`, `192.168/16`) özəl diapazonlardır.
- IPv6 128-bitdir (`2000::/3`, `fd00::/8`, `fe80::/10`) və SLAAC ilə avtomatik ünvanlanır.
- **Rəsmi mənbələr:** RFC 1918, RFC 4632 (CIDR), RFC 4291 (IPv6 Addressing), RFC 4862 (SLAAC).
- **Yoxlanma tarixi:** `2026-12-24`

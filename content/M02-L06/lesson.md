---
code: M02-L06
slug: m02-l06-dns-ve-dhcp
title: "DNS və DHCP"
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
  - M02-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**DNS (Domain Name System)** insan oxuya bilən domen adlarını (`cyberlab.az`) IP ünvanlarına çevirir (UDP/TCP port `53`), **DHCP (Dynamic Host Configuration Protocol)** isə şəbəkəyə yeni qoşulan cihazlara avtomatik IP, maska, gateway və DNS serveri verir (UDP port `67/68`). Hücumçular üçün DNS zone transfer (`AXFR`) daxili şəbəkə xəritəsini, DHCP spoofing isə MitM imkanı yaradır.

### Gündəlik həyatdan bənzətmə (Analogy)

- **DNS:** Telefon kitabçasıdır — dostunuzun adını (`example.az`) axtarıb nömrəsini (`93.184.216.34`) tapırsınız.
- **DHCP (DORA):** Otelə giriş zamanı qeydiyyat masasıdır — sizə müvəqqəti otaq nömrəsi (IP), mərtəbə açarı (Gateway) və məlumat kitabçası (DNS) verir.

### DNS Sorğu və DHCP DORA Diaqramı

```text
DNS:  [Klient] --(1. Recursive Query)--> [Resolver] --(2. Iterative)--> [Root/TLD/Auth]
DHCP: [Klient] --Discover--> [Server] --Offer--> [Klient] --Request--> [Server] --Ack--> [Klient]
```

<!-- section:subtopic-records -->
## 1. `A`, `AAAA`, `CNAME`, `MX`, `TXT` Qeydləri

- **`A`:** Domen adını **IPv4** ünvanına bağlayır (`example.az -> 10.10.1.5`).
- **`AAAA`:** Domen adını **IPv6** ünvanına bağlayır.
- **`CNAME`:** Ləqəb (`www.example.az -> example.az`).
- **`MX`:** E-poçt serverini və prioritetini göstərir (`10 mail.example.az`).
- **`TXT`:** Mətn qeydləri (**SPF**, **DKIM**, **DMARC**, domen doğrulama və ya gizli CTF məlumatları).

```bash
dig @127.0.0.1 -p 5353 TXT secret.cyberlab.local +short
```
- `@127.0.0.1`: Sorğunu bu DNS serverinə göndər.
- `-p 5353`: Xüsusi DNS portu.
- `TXT`: Qeyd növü.
- `+short`: Yalnız cavab dəyərini qısa şəkildə çap edir.

<!-- section:subtopic-recursion -->
## 2. Rekursiya və İterasiya (`Recursion`)

Klient lokal resolverə **rekursiv sorğu** göndərir ("Mənim yerimə tam IP-ni tap gətir"). Resolver isə Root -> TLD -> Authoritative serverlərə **iterativ sorğular** göndərir. Açıq rekursiv resolverlər (Open Resolver) **DNS Amplification DDoS** hücumunda istifadə olunur!

<!-- section:subtopic-axfr -->
## 3. Zone Transfer (`AXFR`)

**AXFR** əsas (Primary) DNS serverindən ehtiyat (Secondary) DNS serverinə bütün domen qeydlərini kopyalamaq üçündür (TCP `53`). Əgər `allow-transfer` yalnız ehtiyat serverin IP-si ilə məhdudlaşdırılmazsa, istənilən şəxs `dig AXFR @ns1.domain.local domain.local` ilə **bütün daxili host adlarını** endirə bilər!

<!-- section:subtopic-dhcp -->
## 4. DHCP DORA Prosesi

1. **Discover** (Broadcast: "Burada DHCP serveri varmı?")
2. **Offer** ("Bu IP-ni təklif edirəm")
3. **Request** ("Bu IP-ni seçirəm")
4. **Acknowledge** ("Təsdiqləndi, icarə müddəti = Lease Time")

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`ping 1.1.1.1` işləyir, `ping domain.az` işləmir:** DNS problemdir (`/etc/resolv.conf` və UDP/53 yoxlayın).
2. **`dig AXFR` `Transfer failed` verir:** DNS server düzgün qorunur (`allow-transfer` bağlıdır).

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **DNS Zone Transfer (AXFR)** ilə daxili xəritə çıxarmaq; **DNS Tunneling** (`TXT`/`A` alt-domenləri ilə C2/məlumat sızması); **Rogue DHCP Server** (saxta Gateway/DNS paylayıb MitM qurmaq); **DNS Cache Poisoning**.
- **Aşkarlama (Blue Team):** DNS loglarında uzun/yüksək entropiyalı alt-domen sorğuları, `AXFR` sorğuları, şəbəkədə icazəsiz DHCP Offer paketləri.
- **Müdafiə (Hardening):** `allow-transfer` yalnız TSIG açarlı secondary IP-lərə, **DNSSEC** imzalama, open recursion bağlamaq, switch-lərdə **DHCP Snooping** (etibarsız portlardan DHCP Offer/Ack bloklamaq).

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** Python ilə lokal localhost (`127.0.0.1:5353`) üzərində mini DNS cavablayıcı işlədib `dig` ilə sorğulayın və `/lab/fixtures/dns_zone.txt` zona faylını yoxlayın.
- **CTF:** Zona faylındakı `TXT` və gizli alt-domen qeydlərindən flagı çıxarıb `/workspace/dns_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- DNS `A/AAAA/CNAME/MX/TXT` qeydlərini idarə edir; `AXFR` məhdudlaşdırılmalıdır.
- DHCP **DORA** axını ilə işləyir və **DHCP Snooping** ilə qorunur.
- **Rəsmi mənbələr:** RFC 1035 (DNS), RFC 2131 (DHCP), RFC 5936 (AXFR), BIND9 ARM.
- **Yoxlanma tarixi:** `2026-12-24`

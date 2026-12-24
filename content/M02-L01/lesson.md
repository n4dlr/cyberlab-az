---
code: M02-L01
slug: m02-l01-osi-ve-tcp-ip
title: "OSI və TCP/IP"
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
  - M01-L06
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Şəbəkədə bir mesaj göndərildikdə o, birbaşa kabelə tullanmır; mərhələli şəkildə başlıqlarla (Headers) bükülür və qarşı tərəfdə qat-qat açılır. **OSI (7 qat)** və praktiki **TCP/IP (4 qat)** modelləri şəbəkə trafiki analizinin (Wireshark / `tshark` / `tcpdump`), firewall qaydalarının və hücum aşkarlamanın ortaq dilidir.

### Gündəlik həyatdan bənzətmə (Analogy)

Enkapsulyasiyanı **poçt göndərişinə** bənzədin: məktubu (Application Data) zərfə qoyub üstünə alıcı adını (TCP Port), sonra böyük qutuya qoyub üstünə şəhər/küçə ünvanını (IP), sonra isə kuryer maşınının nömrəsini (MAC Frame) yazırsınız.

### OSI vs TCP/IP və Enkapsulyasiya Diaqramı

```text
OSI 7 Qat                  TCP/IP 4 Qat        PDU (Məlumat Vahidi)
7. Application (HTTP/DNS) ─┐
6. Presentation (TLS)      ├─ Application   ─> Data / Message
5. Session                 ┘
4. Transport (TCP/UDP)     ── Transport     ─> Segment (TCP) / Datagram (UDP)
3. Network (IPv4/IPv6)     ── Internet      ─> Packet (IP)
2. Data Link (Ethernet)    ─┐
1. Physical (Kabel/Wi-Fi)  ─┴ Link/Access   ─> Frame (MAC) -> Bits
```

<!-- section:subtopic-layers -->
## 1. 7 Qat (OSI Modeli)

1. **Physical (L1):** Bitlər, elektrik/optik/radio siqnallar.
2. **Data Link (L2):** Ethernet, **MAC ünvanı**, Switch, ARP.
3. **Network (L3):** **IP ünvanı**, Routing, ICMP.
4. **Transport (L4):** **TCP/UDP**, **Portlar**, etibarlılıq.
5. **Session (L5):** Sessiya başlanğıcı və sinxronizasiya.
6. **Presentation (L6):** Kodlaşdırma, sıxışdırma, TLS şifrələməsi.
7. **Application (L7):** HTTP, DNS, SSH, SMTP.

**Praktik yoxlama:** TCP/IP modelində 5-6-7-ci qatların **Application** qatında birləşdiyini qeyd edin.

<!-- section:subtopic-encapsulation -->
## 2. Enkapsulyasiya (Encapsulation)

Göndərici yuxarıdan aşağıya hər qatda öz başlığını (**Header**) əlavə edir (`L7 -> L4 -> L3 -> L2 -> L1`), alıcı isə aşağıdan yuxarıya (**De-encapsulation**) başlıqları soyur.

```bash
tshark -r /lab/fixtures/layered_capture.pcap -V | head -n 25
```
- `-r`: PCAP faylını oxuyur (`read`).
- `-V`: Hər paketin bütün qatlarını (Frame -> Ethernet -> IP -> UDP/TCP -> Data) açaraq göstərir (`verbose`).

**Praktik yoxlama:** `tshark -r /lab/fixtures/layered_capture.pcap -T fields -e frame.protocols` ilə qat zəncirini (`eth:ethertype:ip:udp:data`) görün.

<!-- section:subtopic-pdu -->
## 3. PDU (Protocol Data Unit)

Hər qatda məlumatın adı fərqlidir: L7 = **Data**, L4 = **Segment** (TCP) / **Datagram** (UDP), L3 = **Packet**, L2 = **Frame**, L1 = **Bits**.

<!-- section:subtopic-mac -->
## 4. MAC Ünvanı (Media Access Control — L2)

48-bitlik (6 bayt, məs. `00:11:22:33:44:55`) fiziki/aparat ünvanıdır; ilk 3 bayt **OUI** (istehsalçı kodu) adlanır. Yalnız lokal şəbəkə (L2 broadcast domain) daxilində keçərlidir.

```bash
ip link show
```
- `link show`: L2 interfeysləri və onların MAC (`link/ether`) ünvanlarını göstərir.

<!-- section:subtopic-ip -->
## 5. IP Ünvanı (Internet Protocol — L3)

Məntiqi şəbəkə ünvanıdır (`192.168.1.10` və ya `2001:db8::1`), router-lər vasitəsilə şəbəkələr arası marşrutlama (routing) aparır.

```bash
ip -br -4 addr show
```
- `-br`: Yığcam (`brief`) çıxış.
- `-4`: Yalnız IPv4 ünvanlarını göstərir.

<!-- section:subtopic-port -->
## 6. Port (L4 — `0..65535`)

Port bir host daxilində trafikin hansı tətbiqə çatacağını müəyyən edən 16-bitlik nömrədir:
- `0–1023`: Well-known ports (`22` SSH, `53` DNS, `80` HTTP, `443` HTTPS).
- `1024–49151`: Registered ports (`5432` PostgreSQL, `8080` HTTP alt).
- `49152–65535`: Ephemeral (müvəqqəti klient) portları.

<!-- section:subtopic-socket -->
## 7. Socket (`IP:Port` + Protokol)

**Socket** rabitənin tam son nöqtəsidir (`TCP 127.0.0.1:8080`). Sistemdə açıq soketləri `ss` ilə yoxlayırıq:

```bash
ss -tulnp
```
- `-t`: TCP soketləri.
- `-u`: UDP soketləri.
- `-l`: Yalnız dinləyən (`LISTEN`) portlar.
- `-n`: Ad həlli etmədən rəqəmsal portları göstər (`numeric`).
- `-p`: Soketi açan prosesin adını/PID-ni göstər.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`Connection refused`:** L3 (IP) əlçatandır, lakin hədəf hostda L4 portu dinləyən proses yoxdur (`ss -tulnp` yoxlayın).
2. **`No route to host` / Timeout:** L3 marşrutu yoxdur və ya L3/L4 firewall paketi drop edir.
3. **`tshark` yalnız hex göstərir:** `-T fields -e data.text` və ya `xxd -r -p` ilə ASCII mətnə çevirin.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** L2-də MAC spoofing, L3-də IP spoofing/tunneling (ICMP covert channel), L7 protokollarını qeyri-standart portlarda gizlətmək.
- **Aşkarlama (Blue Team):** `tshark`/`tcpdump` ilə qatlar üzrə anomaliyaları (məs. UDP paketlərində gizli HTTP/shell məlumatı) və `ss -tulnp` ilə naməlum dinləyən soketləri aşkarlamaq.
- **Müdafiə (Hardening):** Hər qatda ayrıca müdafiə (L2 port security/DAI, L3 seqmentasiya, L4 firewall allowlist, L7 TLS + WAF).

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/layered_capture.pcap` faylını `tshark` ilə analiz edib `/workspace/osi_report.json` faylına `src_mac`, `dst_ip`, `dst_port` və `payload_flag` sahələrini yazın.
- **CTF:** PCAP paketinin L7 payload-unda gizlədilmiş flagı çıxarıb `verify.py` ilə yoxlayın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- OSI (7 qat) anlayış, TCP/IP (4 qat) tətbiq modelidir; hər qat enkapsulyasiya ilə öz başlığını əlavə edir.
- **Rəsmi mənbələr:** RFC 1122 (Internet Host Requirements), Wireshark/tshark User's Guide, Linux `ss(8)`.
- **Yoxlanma tarixi:** `2026-12-24`

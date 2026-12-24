---
code: M02-L05
slug: m02-l05-tcp-ve-udp
title: "TCP və UDP"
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
  - M02-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Transport qatında (L4) iki əsas protokol var: etibarlı, bağlantı-əsaslı **TCP** və sürətli, bağlantısız **UDP**. Port skanlarının (`SYN scan` vs `UDP scan`) niyə fərqli nəticə verdiyini, SYN Flood hücumunun nə olduğunu, `tshark`-da TCP axınını (stream) necə birləşdirməyi başa düşmək üçün TCP/UDP mexanizmini bilməlisiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

- **TCP:** Telefon zəngidir — əvvəl "Alo?" (SYN), "Bəli, eşidirəm" (SYN-ACK), "Başlayaq" (ACK) deyib əlaqə qurursunuz; bir söz düşməsə yenidən soruşursunuz.
- **UDP:** Poçt qutusuna açıqca atmaq kimidir — çatdı-çatmadı təsdiqi gözləmədən göndərirsiniz (DNS, DHCP, video axın üçün idealdır).

### TCP 3-Yollu Əl Sıxma (3-Way Handshake) Diaqramı

```text
[Klient]                                [Server]
   | ---- SYN (seq=x) -------------------> |
   | <--- SYN, ACK (seq=y, ack=x+1) ------ |
   | ---- ACK (seq=x+1, ack=y+1) --------> |
   | ==== ESTABLISHED (Məlumat axını) ==== |
```

<!-- section:subtopic-handshake -->
## 1. TCP 3-Yollu Əl Sıxma (`Handshake`)

Hər TCP bağlantısı **SYN -> SYN-ACK -> ACK** ardıcıllığı ilə açılır, normal bağlanış isə **FIN -> ACK -> FIN -> ACK** (və ya ani kəsilmə **RST**) ilə olur.

<!-- section:subtopic-flags -->
## 2. TCP Bayraqları (Flags)

TCP başlığında 6 əsas bayraq var:
- **`SYN`:** Bağlantı başlatma.
- **`ACK`:** Alınan baytları təsdiqləmə.
- **`FIN`:** Bağlantını nəzakətli bitirmə.
- **`RST`:** Bağlantını dərhal sıfırlama (port bağlıdırsa server RST qaytarır).
- **`PSH`:** Məlumatı buferdə gözlətmədən dərhal tətbiqə ötür.
- **`URG`:** Təcili məlumat göstəricisi.

```bash
tshark -r /lab/fixtures/tcp_stream.pcap -T fields -e tcp.stream -e tcp.flags.str -e tcp.payload
```

<!-- section:subtopic-sequence -->
## 3. Sequence və Acknowledgment Nömrələri

**SEQ** göndərilən baytların sırasını, **ACK** isə qarşı tərəfdən gözlənilən növbəti bayt nömrəsini göstərir. Bu mexanizm paketlərin itməsini və yerinin dəyişməsini aşkarlayıb düzəldir.

<!-- section:subtopic-window -->
## 4. Pəncərə Ölçüsü (`Window Size`)

**TCP Window** alıcının təsdiq (ACK) gözləmədən eyni anda qəbul edə biləcəyi bayt həcmidir (Flow Control). `Window=0` alıcının buferinin dolduğunu göstərir.

<!-- section:subtopic-timeout -->
## 5. Timeout və Retransmission

Göndərici müəyyən vaxt (`RTO`) ərzində `ACK` almazsa, paketi **Retransmission** edir. Firewall paketi səssizcə `DROP` etdikdə klient `SYN` göndərib cavab almadığı üçün timeout-a düşür (`REJECT` isə dərhal `RST`/ICMP qaytarır).

<!-- section:subtopic-port-states -->
## 6. Port Vəziyyətləri (`OPEN`, `CLOSED`, `FILTERED`)

- **OPEN:** Server `SYN-ACK` qaytarır.
- **CLOSED:** Server `RST` (TCP) və ya `ICMP Port Unreachable` (UDP) qaytarır.
- **FILTERED:** Firewall paketi `DROP` edir, cavab gəlmir (timeout).

```bash
nc -l -p 4455 >/tmp/nc_in.txt &
NPID=$!; sleep 0.3; printf "SALAM-TCP\n" | nc -w 2 127.0.0.1 4455; wait $NPID || true
```
- `nc` (`netcat`): TCP/UDP bağlantıları yaradan və dinləyən şəbəkə aləti.
- `-l`: Dinləmə rejimi (`listen`).
- `-p 4455`: Dinlənəcək port.
- `-w 2`: 2 saniyəlik timeout.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`TIME_WAIT` soketləri çoxdur:** Bağlantını aktiv bağlayan tərəf 2*MSL (adətən 60s) gözləyir; yüksək yüklü serverlərdə `ss -tan state time-wait` ilə izlənilir.
2. **UDP skanı çox yavaşdır və `open|filtered` çıxır:** UDP-də handshake olmadığı üçün cavab gəlməyəndə portun açıq yoxsa firewall tərəfindən drop edildiyi bilinmir.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **SYN Flood DoS** (yarımçıq `SYN` göndərərək serverin SYN növbəsini doldurmaq), **SYN Stealth Scan (`nmap -sS`)** (tam handshake etmədən `SYN-ACK` görüb `RST` göndərmək), **TCP Session Hijacking** (proqnozlaşdırılan SEQ nömrəsi).
- **Aşkarlama (Blue Team):** `SYN_RECV` soketlərinin kəskin artması (`ss -tan state syn-recv`), qısa müddətdə çoxlu portlara `SYN` göndərən mənbə IP-lər (port scan).
- **Müdafiə (Hardening):** Kerneldə **SYN Cookies (`net.ipv4.tcp_syncookies=1`)** aktivləşdirmək, firewall-da connection rate limit, təsadüfi ISN (Initial Sequence Number) istifadəsi.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `nc` (netcat) ilə localhost üzərində lokal TCP klient-server sınağı aparın.
- **CTF:** `/lab/fixtures/tcp_stream.pcap` faylındakı parçalanmış TCP axınını (`tcp.stream eq 0`) `tshark -z follow,tcp,ascii,0` ilə birləşdirib flagı çıxarın və `/workspace/tcp_flag.txt` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- TCP (`SYN/SYN-ACK/ACK`, SEQ/ACK, Window) etibarlı axın, UDP sürətli datagram ötürməsi verir.
- `DROP` `filtered`, `RST` isə `closed` port vəziyyəti yaradır; `tcp_syncookies=1` SYN Flood-a qarşı qoruyur.
- **Rəsmi mənbələr:** RFC 9293 (TCP), RFC 768 (UDP), `nc(1)`, `tshark(1)`.
- **Yoxlanma tarixi:** `2026-12-24`

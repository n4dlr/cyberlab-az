---
code: M02-L03
slug: m02-l03-ethernet-arp-vlan
title: "Ethernet, ARP, VLAN"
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
  - M02-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Lokal şəbəkədə (LAN — Layer 2) cihazlar IP ilə deyil, **MAC ünvanı** ilə danışır. **Switch**, **MAC cədvəli**, **ARP (Address Resolution Protocol)**, **VLAN (802.1Q)** və **STP** lokal şəbəkənin həm performansını, həm də seqmentasiyasını təmin edir. Lakin L2 protokolları etibar əsaslıdır: **ARP Spoofing** (MitM), **MAC Flooding** və **VLAN Hopping** lokal şəbəkə hücumlarının əsasını təşkil edir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **ARP:** Səs-küylü otaqda *"10.10.1.5 kimdir? Zəhmət olmasa mənə kart nömrəni (MAC) de!"* deyə qışqırmaqdır (Broadcast Request -> Unicast Reply).
- **VLAN (802.1Q):** Eyni fiziki binanın içində iki fərqli şöbənin işçilərinə fərqli rəngli lentlər (VLAN Tag) taxmaqdır ki, bir-birinin otağına girməsinlər.

### L2 Switch, ARP və 802.1Q VLAN Diaqramı

```text
[Host A: VLAN 10] --(Access Port)--> [Switch: MAC Table] ==(Trunk 802.1Q Tag 10/20)==> [Router]
                                          |
                              ARP Broadcast (FF:FF:FF:FF:FF:FF)
```

<!-- section:subtopic-switch -->
## 1. Switch (L2 Kommutator)

Hub-dan fərqli olaraq **Switch** gələn Ethernet kadrını (Frame) bütün portlara deyil, yalnız hədəf MAC ünvanının olduğu porta göndərir (unicast). Hər port ayrı toqquşma domenidir (Collision Domain).

<!-- section:subtopic-mac-table -->
## 2. MAC Cədvəli (CAM Table)

Switch bir portdan kadr aldıqda mənbə MAC ünvanını (`src MAC`) və port nömrəsini **MAC cədvəlinə** yazır. Hədəf MAC cədvəldə yoxdursa, kadr gəldiyi portdan başqa bütün portlara yayılır (Unknown Unicast Flooding).

```bash
ip neighbor show 2>/dev/null || arp -n 2>/dev/null || echo "ip neigh"
```
- `ip neighbor show`: Lokal şəbəkədə öyrənilmiş IP -> MAC uyğunlaşdırma keşini göstərir.

<!-- section:subtopic-arp -->
## 3. ARP (Address Resolution Protocol)

ARP IPv4 ünvanını MAC ünvanına çevirir:
1. **ARP Request (Broadcast `ff:ff:ff:ff:ff:ff`):** "Who has 10.10.1.1? Tell 10.10.1.5"
2. **ARP Reply (Unicast):** "10.10.1.1 is at `00:11:22:33:44:55`"
**Təhlükə:** ARP-da autentifikasiya yoxdur; istənilən host saxta **Gratuitous ARP** göndərərək özünü Gateway kimi təqdim edə bilər (**ARP Spoofing / MitM**).

```bash
tshark -r /lab/fixtures/arp_anomaly.pcap -Y "arp"
```
- `-Y "arp"`: Yalnız ARP protokoluna aid paketləri filtrləyir (Display Filter).

<!-- section:subtopic-trunk -->
## 4. Access və Trunk Portlar

- **Access port:** Yalnız **bir VLAN**-a aiddir (son istifadəçi kompüteri buraya qoşulur, tag yoxdur).
- **Trunk port:** Switch-lər və ya Switch–Router arasında **bir neçə VLAN**-ın trafikini daşıyır.

<!-- section:subtopic-8021q -->
## 5. IEEE 802.1Q (VLAN Tagging)

Trunk üzərindən gedən Ethernet kadrına **4 baytlıq 802.1Q etiketi** (`TPID 0x8100` + 12-bitlik `VLAN ID: 1..4094`) əlavə olunur. Yalnız `Native VLAN` etiketsiz gedir (buna görə təhlükəsizlikdə Native VLAN istifadə olunmayan boş VLAN-a köçürülür).

<!-- section:subtopic-stp -->
## 6. STP (Spanning Tree Protocol — IEEE 802.1D / 802.1w)

İki switch arasında ehtiyat (redundant) kabellər qoşulduqda L2 **Broadcast Storm** (sonsuz döngə) yaranır. **STP** ən kiçik Bridge ID-yə malik **Root Bridge** seçir və döngü yaradan artıq portları məntiqi olaraq **Blocking** vəziyyətinə salır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Eyni VLAN-da iki host danışmır, amma fərqli switch-lərdədir:** Switch-lər arası Trunk portda həmin VLAN icazəli (`allowed vlan`) siyahısında olmaya bilər.
2. **İki cihaz eyni IP-ni alır (`Duplicate IP`):** `arping` və ya `tshark` ilə iki fərqli MAC-dan gələn ARP Reply-ləri yoxlayın.
3. **Şəbəkə birdən-birə donur:** STP söndürülüb və L2 loop yaranıb.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **ARP Spoofing** (victim və gateway-ə saxta ARP Reply göndərərək MitM), **MAC Flooding** (`macof` ilə CAM cədvəlini doldurub switch-i hub kimi işləməyə məcbur etmək), **VLAN Hopping** (DTP spoofing / Double Tagging) və **STP Root Hijacking** (ən aşağı prioritetli BPDU göndərmək).
- **Aşkarlama (Blue Team):** `tshark` ilə eyni IP üçün iki fərqli MAC ünvanı (`arp.duplicate-address-detected`), sıçrayışlı ARP Reply sayı və ya naməlum BPDU paketlərini aşkarlamaq.
- **Müdafiə (Hardening):** **DAI (Dynamic ARP Inspection)** + **DHCP Snooping**, **Port Security** (port başına maks MAC sayı), istifadə olunmayan portlarda DTP söndürmək (`switchport mode access`, `nonegotiate`), Native VLAN-ı dəyişmək, **BPDU Guard** aktivləşdirmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/arp_anomaly.pcap` faylını `tshark` ilə analiz edib ARP trafikini və IP->MAC uyğunluqlarını çıxarın.
- **CTF:** PCAP-da eyni gateway IP-si (`10.50.0.1`) üçün saxta MAC elan edən ARP spoofing hücumçusunun MAC ünvanını və paketdə gizlənmiş flagı tapıb `/workspace/arp_audit.json` yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Switch MAC cədvəli ilə L2 trafiki yönləndirir, ARP IP-ni MAC-a çevirir, 802.1Q VLAN seqmentasiya yaradır, STP döngülərin qarşısını alır.
- L2 hücumlarına qarşı əsas üçlük: **DHCP Snooping + DAI + Port Security + BPDU Guard**.
- **Rəsmi mənbələr:** RFC 826 (ARP), IEEE 802.1Q (VLAN), IEEE 802.1w (RSTP), Wireshark ARP Reference.
- **Yoxlanma tarixi:** `2026-12-24`

---
code: M02-L04
slug: m02-l04-routing-ve-nat
title: "Routing və NAT"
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
  - M02-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Fərqli alt şəbəkələr arasındakı paketləri daşıyan mexanizm **Routing (Marşrutlama)**, daxili özəl IP-ləri internetə çıxaran və ya gizlədən mexanizm isə **NAT (Network Address Translation)** adlanır. Şəbəkə topologiyasını anlamaq, pivot zamanı niyə daxili şəbəkəyə gedə bilmədiyinizi izah etmək (`ip route`) və saxta marşrut/NAT qaydalarını tapmaq üçün bu biliklər zəruridir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Routing Cədvəli:** Hava limanındakı uçuş tablosudur — "10.20.0.0/24 şəhərinə getmək üçün 10.10.0.1 qapısından (Next Hop) keç".
- **Default Gateway (`0.0.0.0/0`):** "Əgər gedəcəyin yer cədvəldə yoxdursa, bu əsas çıxış qapısına get."
- **NAT/PAT:** Ofis binasının resepsiyonudur — içəridəki 50 işçinin (özəl IP-lər) hamısı xaricə zəng edəndə yalnız ofisin tək rəsmi nömrəsi (ictimai IP) və daxili əlavə nömrə (Port) görünür.

### Routing və NAT Diaqramı

```text
[LAN: 10.10.1.0/24] ---> [Router (ip_forward=1)] ---> [WAN / Seqment B: 10.20.2.0/24]
   (GW: 10.10.1.1)          | SNAT / PAT (Masquerade)
                            +--> Çıxış IP + Unikal Mənbə Port
```

<!-- section:subtopic-static-route -->
## 1. Statik Marşrut (Static Route)

Administrator tərəfindən əl ilə yazılan marşrutdur; **Longest Prefix Match** (ən uzun/spesifik prefiks) qaydası ilə seçilir (`/28` `/24`-dən, `/24` isə `0.0.0.0/0`-dan üstündür).

```bash
ip route show
```
- `ip route show`: Aktiv marşrutlaşdırma cədvəlini göstərir.

<!-- section:subtopic-gateway -->
## 2. Default Gateway (`0.0.0.0/0`)

Daha spesifik marşrut tapılmadıqda bütün paketlər `default via <GW_IP>` marşrutuna göndərilir. İzolyasiyalı lab konteynerlərində `default` marşrut ümumiyyətlə olmur!

<!-- section:subtopic-ospf -->
## 3. OSPF Əsasları (Dinamik Routing)

**OSPF (Open Shortest Path First)** böyük şəbəkələrdə router-lərin **LSA (Link-State Advertisement)** paketləri ilə ən qısa yolu (Dijkstra SPF alqoritmi) avtomatik hesabladığı IGP protokoludur (IP protocol 89).

<!-- section:subtopic-nat -->
## 4. NAT (SNAT & DNAT)

- **SNAT (Source NAT):** Gedən paketin mənbə IP-sini dəyişir (daxili host -> internet).
- **DNAT (Destination NAT / Port Forwarding):** Gələn paketin hədəf IP/portunu daxili serverə yönləndirir.

<!-- section:subtopic-pat -->
## 5. PAT (Port Address Translation / NAT Overload)

Yüzlərlə daxili cihazın **tək bir ictimai IP** üzərindən fərqli mənbə portları ilə (məs. `10.10.1.5:51001` -> `203.0.113.1:60001`) xaricə çıxmasına imkan verən ən geniş yayılmış NAT növüdür.

<!-- section:subtopic-traceroute -->
## 6. `traceroute` (Yol İzlmə)

`traceroute` paketin hədəfə çatana qədər keçdiyi bütün router-ləri (hops) **TTL = 1, 2, 3...** artıraraq və hər hopdan gələn **ICMP Time Exceeded** cavabını ölçərək tapır.

```bash
traceroute -n -m 5 127.0.0.1 2>/dev/null || echo "traceroute -n -m 5 <IP>"
```
- `-n`: DNS ad həlli etmədən yalnız IP-ləri göstərir (sürətlidir).
- `-m 5`: Maksimum hop sayını (`max-ttl`) 5 ilə məhdudlaşdırır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Router-in bir tərəfindən digər tərəfinə ping getmir:** Kerneldə `net.ipv4.ip_forward=1` aktiv edilməyib və ya geri qayıdış marşrutu (Return Route) yoxdur.
2. **Asimmetrik marşrut:** Paket A yolundan gedib B yolundan qayıdanda stateful firewall bağlantını kəsir.
3. **`traceroute` ulduz (`* * *`) göstərir:** Aradakı router ICMP Time Exceeded göndərmir və ya firewall bloklayır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Autentifikasiyasız OSPF/RIP router-lərinə saxta marşrut elan edərək (Route Injection) trafiki öz üzərindən keçirmək; səhv `DNAT` qaydaları ilə daxili idarəetmə portlarının internetə açılması.
- **Aşkarlama (Blue Team):** Routing cədvəlində gözlənilməz `default` və ya `/32` marşrut dəyişikliklərini, OSPF qonşuluq dəyişimlərini (`syslog`) izləmək.
- **Müdafiə (Hardening):** OSPF-də kriptoqrafik autentifikasiya (SHA-2), router-lərdə `uRPF` (Reverse Path Filtering — IP spoofing əleyhinə), yalnız lazımi portlar üçün DNAT.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/routing_table.json` daxilindəki iki şəbəkə (`10.10.0.0/24` və `10.20.0.0/24`) üçün marşrut məntiqini analiz edin və düzgün `next_hop` dəyərlərini hesablayın.
- **CTF:** Səhv konfiqurasiya olunmuş marşrut cədvəlində (`10.99.0.0/24` səhvən başqa gateway-ə yönəlib) düzəliş edib `/workspace/fixed_routes.json` yaradın və `verify.py` icra edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Routing **Longest Prefix Match** qaydası ilə işləyir; NAT/PAT özəl IP-ləri tək ictimai IP arxasında gizlədir.
- **Rəsmi mənbələr:** RFC 2328 (OSPFv2), RFC 3022 (Traditional NAT), Linux `ip-route(8)`, `traceroute(8)`.
- **Yoxlanma tarixi:** `2026-12-24`

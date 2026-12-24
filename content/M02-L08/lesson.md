---
code: M02-L08
slug: m02-l08-firewall-vpn-proxy
title: "Firewall, VPN, proxy"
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
  - M02-L07
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Şəbəkə müdafiəsinin əsas sərhəd nəzarətçiləri **Firewall (şəbəkə divarı)**, **VPN (Virtual Private Network)** və **Proxy**-dir. Təhlükəsiz memarlıqda qayda **Deny-by-Default** (icazə verilməyən hər şey qadağandır) olmalıdır. Yanlış qayda sırası, `0.0.0.0/0`-a açıq idarəetmə portları və ya DMZ ilə daxili DB arasında birbaşa əlaqə kritik sızmalara səbəb olur.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Firewall (Stateful):** Binanın mühafizəçisidir — yalnız qeydiyyatda olan qonaqları (`port 443`) içəri buraxır və əgər içəridən kimsə çölə məktub göndəribsə (`ESTABLISHED`), cavabını geri buraxır.
- **VPN (WireGuard):** İki bina arasında yeraltı şifrələnmiş tuneldir.
- **Forward vs Reverse Proxy:** Forward proxy sizin yerinizə çöldən məlumat gətirən köməkçidir; Reverse proxy (məs. Nginx) isə çöldən gələn müştəriləri qarşılayıb daxili serverlərə paylayan resepsiyondur.

### DMZ, Seqmentasiya və Reverse Proxy Diaqramı

```text
[İnternet] ---> [Firewall: Deny-by-Default]
                      |
                      +---> [DMZ: Nginx Reverse Proxy (443)]
                                   | (Yalnız port 9000)
                                   v
                            [Daxili Zona: App + PostgreSQL (İnternetsiz)]
```

<!-- section:subtopic-nftables -->
## 1. `nftables` (Müasir Linux Firewall)

`nftables` köhnə `iptables`-ı əvəz edir (`table -> chain -> rule`). Təhlükəsiz baza siyasəti: `policy drop;` qoyub yalnız lazımi portlara `accept` verməkdir.

```text
table inet filter {
  chain input {
    type filter hook input priority 0; policy drop;
    ct state established,related accept
    iif "lo" accept
    tcp dport 443 accept
  }
}
```
- `policy drop;`: Uyğun qayda tapılmazsa paketi səssizcə atır (**Deny-by-Default**).
- `ct state established,related accept`: Artıq qurulmuş bağlantıların cavab paketlərinə icazə verir (**Stateful**).
- `iif "lo" accept`: Loopback (`127.0.0.1`) trafikinə icazə verir.

<!-- section:subtopic-stateful -->
## 2. Stateful vs Stateless Filtr

- **Stateless:** Hər paketə tək-tək baxır (bağlantının tarixini bilmir).
- **Stateful (`conntrack`):** Bağlantı cədvəli (`NEW`, `ESTABLISHED`, `RELATED`) saxlayır; beləliklə cavab paketləri üçün əlavə qayda açmağa ehtiyac qalmır.

<!-- section:subtopic-wireguard -->
## 3. WireGuard (Müasir VPN)

**WireGuard** Linux kernelində işləyən, az kodlu (~4000 sətir), **Curve25519 + ChaCha20-Poly1305** istifadə edən UDP əsaslı (default `51820`) sürətli VPN-dir. Yalnız `PublicKey` və `AllowedIPs` uyğun gələn peer-lərə cavab verir (kənar skanlara qarşı səssizdir).

<!-- section:subtopic-proxy -->
## 4. Forward və Reverse Proxy

- **Forward Proxy:** Klient tərəfdə oturur, daxili istifadəçilərin internetə çıxışını filtrasiya/keşləmə edir.
- **Reverse Proxy (Nginx, Envoy, HAProxy):** Server tərəfdə oturur; TLS termination, rate limit, WAF və backend gizlətməsini yerinə yetirir.

<!-- section:subtopic-dmz -->
## 5. DMZ (Demilitarized Zone)

İnternetə açıq olan veb/mail/DNS serverləri birbaşa daxili şəbəkədə deyil, ayrıca **DMZ** seqmentində yerləşdirilir. DMZ kompromiss edilsə belə, daxili DB/AD-yə çıxış yalnız sərt firewall qaydaları ilə məhdudlaşdırılır.

<!-- section:subtopic-segmentation -->
## 6. Şəbəkə Seqmentasiyası

Şəbəkəni rollara görə bölmək (İstifadəçilər, Serverlər, İdarəetmə, Lablar) lateral movement-i dayandırır. Məsələn, CyberLab AZ-də hər lab konteyneri ayrıca `internal: true` şəbəkəsində saxlanılır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`policy drop` qoyduqdan sonra `localhost` belə işləmir:** `iif "lo" accept` qaydası unudulub.
2. **Qayda siyahının sonuna yazılıb, amma yuxarıda `drop` var:** Firewall qaydaları **yuxarıdan aşağıya ilk uyğunluqda** icra olunur!

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Qayda sırası səhvlərindən yararlanmaq, Reverse Proxy-də `X-Forwarded-For` / `Host` header spoofing etmək, DMZ hostu üzərindən daxili seqmentə pivot etmək.
- **Aşkarlama (Blue Team):** Firewall drop logları, DMZ-dən daxili seqmentə icazəsiz bağlantı cəhdləri, `nft list ruleset` auditi.
- **Müdafiə (Hardening):** **Deny-by-Default**, DMZ-dən daxili zonaya yeni əlaqə başlatmağı (`NEW`) qadağan etmək, idarəetmə portlarını yalnız WireGuard VPN üzərindən açmaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/broken_firewall.nft` faylını analiz edib **Deny-by-Default** prinsipinə uyğun (`/workspace/hardened_firewall.nft`) yazın.
- **CTF:** Firewall qayda zəncirində admin servisinə (`port 8443`) çatışı bloklayan səhv `drop` qaydasını tapıb düzəldin və `/workspace/fw_audit.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `nftables` stateful və deny-by-default olmalıdır; WireGuard minimal və güclü VPN-dir; DMZ və seqmentasiya lateral movement-i əngəlləyir.
- **Rəsmi mənbələr:** Netfilter nftables Wiki, WireGuard Whitepaper, NIST SP 800-41 (Firewalls).
- **Yoxlanma tarixi:** `2026-12-24`

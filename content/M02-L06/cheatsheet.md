# M02-L06 Cheat Sheet — DNS və DHCP

| Qeyd / Əmr | Məqsəd |
|---|---|
| `A` / `AAAA` | Domen -> IPv4 / IPv6 |
| `CNAME` / `MX` / `TXT` | Ləqəb / Poçt serveri / Mətn (SPF, DMARC) |
| `dig @<DNS> domain.az ANY +short` | Qısa DNS sorğusu |
| `dig @<DNS> domain.az AXFR` | Zone transfer testi (təhlükəsizlik auditi) |
| **DHCP DORA** | Discover -> Offer -> Request -> Ack (`UDP 67/68`) |

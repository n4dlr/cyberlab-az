# M02-L08 Cheat Sheet — Firewall, VPN, proxy

| Texnologiya | Əsas Prinsip |
|---|---|
| `nftables` | `policy drop;`, `ct state established,related accept`, `iif "lo" accept` |
| **Stateful Firewall** | Bağlantı vəziyyətini (`conntrack`) izləyir |
| **WireGuard** | UDP `51820`, `PublicKey` + `AllowedIPs` |
| **Reverse Proxy** | Nginx TLS/CSP/Rate-limit + backend gizlətmə |
| **DMZ & Seqmentasiya** | Xarici servislər təcrid olunmuş DMZ-də, DB internetdən bağlı |

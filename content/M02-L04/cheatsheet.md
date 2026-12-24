# M02-L04 Cheat Sheet — Routing və NAT

| Əmr / Anlayış | İzah |
|---|---|
| `ip route show` | Marşrutlaşdırma cədvəli |
| `ip route get 10.20.0.5` | Konkret IP üçün seçilən yol |
| `traceroute -n -m 10 <IP>` | `-n` IP-lər, `-m` maks hop |
| `sysctl net.ipv4.ip_forward` | Router forwarding statusu |
| **SNAT / PAT** | Çıxan mənbə IP/port dəyişimi |
| **DNAT** | Gələn hədəf IP/port yönləndirməsi |

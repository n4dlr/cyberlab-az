# M02-L05 Cheat Sheet — TCP və UDP

| Əmr / Parametr | İzah |
|---|---|
| `nc -l -p 4455` | TCP 4455 portunda server kimi dinlə |
| `nc -nv -w 2 <IP> 4455` | Klient qoşulması (`-n` DNS-siz, `-v` verbose) |
| `ss -tan state syn-recv` | Yarımçıq TCP bağlantılar (SYN Flood izi) |
| `tshark -r f.pcap -q -z follow,tcp,ascii,0` | TCP axınını birləşdirib oxumaq |
| `sysctl net.ipv4.tcp_syncookies=1` | SYN Flood müdafiəsi |

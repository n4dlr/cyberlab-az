# M02-L01 Cheat Sheet — OSI və TCP/IP

| Əmr | Parametrlər | İzah |
|---|---|---|
| `ip -br -4 addr show` | `-br` qısa, `-4` IPv4 | IP ünvanları |
| `ip link show` | L2 interfeyslər | MAC ünvanları |
| `ss -tulnp` | `-t` TCP, `-u` UDP, `-l` listen, `-n` numeric, `-p` proses | Açıq portlar |
| `tshark -r file.pcap -V` | `-r` oxu, `-V` bütün qatlar | Paket analizi |
| `tshark -r file.pcap -T fields -e data` | `-T fields` | Sahə çıxarma |

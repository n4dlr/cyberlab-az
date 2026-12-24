# M02-L03 Cheat Sheet — Ethernet, ARP, VLAN

| Anlayış / Əmr | İzah |
|---|---|
| `ip neighbor show` / `arp -n` | Lokal ARP/NDP keş cədvəli |
| `tshark -r file.pcap -Y "arp"` | ARP paketlərini filtrləmək |
| `802.1Q` | 4-baytlıq VLAN etiketi (`1..4094`) |
| `Access` vs `Trunk` | Tək VLAN vs Çoxlu VLAN (tagged) |
| `STP` + `BPDU Guard` | L2 döngü və Root Bridge qoruması |
| `DAI` + `Port Security` | ARP Spoofing və MAC Flooding müdafiəsi |

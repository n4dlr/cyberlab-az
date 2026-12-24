# M02-L03 İstinad Həll (Solution)

```bash
tshark -r /lab/fixtures/arp_anomaly.pcap -Y "arp" -T fields -e arp.src.proto_ipv4 -e arp.src.hw_mac
tshark -r /lab/fixtures/arp_anomaly.pcap -Y "udp" -T fields -e data.data
cat <<'JSON' > /workspace/arp_audit.json
{
  "spoofed_mac": "de:ad:be:ef:13:37",
  "flag": "CYBERLAB-ARP-SPOOF-CAUGHT-2026"
}
JSON
python3 /lab/verify.py
```

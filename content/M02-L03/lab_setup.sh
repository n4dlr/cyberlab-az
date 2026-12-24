#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import socket, struct
from pathlib import Path

def arp_pkt(op, sha, spa, tha, tpa):
    eth = bytes.fromhex(tha.replace(":", "")) if op == 2 else b"\xff"*6
    eth += bytes.fromhex(sha.replace(":", "")) + struct.pack("!H", 0x0806)
    arp = struct.pack("!HHBBH6s4s6s4s", 1, 0x0800, 6, 4, op,
                      bytes.fromhex(sha.replace(":", "")), socket.inet_aton(spa),
                      bytes.fromhex(tha.replace(":", "")), socket.inet_aton(tpa))
    return eth + arp

p1 = arp_pkt(2, "00:11:22:33:44:01", "10.50.0.1", "00:11:22:33:44:99", "10.50.0.50")
p2 = arp_pkt(2, "de:ad:be:ef:13:37", "10.50.0.1", "00:11:22:33:44:99", "10.50.0.50")
payload = b"CYBERLAB-ARP-SPOOF-CAUGHT-2026"
udp = struct.pack("!HHHH", 4444, 5555, 8 + len(payload), 0) + payload
ip_hdr = struct.pack("!BBHHHBBH4s4s", 0x45, 0, 20 + len(udp), 1, 0, 64, 17, 0, socket.inet_aton("10.50.0.50"), socket.inet_aton("10.50.0.1"))
p3 = bytes.fromhex("deadbeef1337") + bytes.fromhex("001122334499") + struct.pack("!H", 0x0800) + ip_hdr + udp

pcap_hdr = struct.pack("<IHHIIII", 0xA1B2C3D4, 2, 4, 0, 0, 65535, 1)
body = b""
for idx, frame in enumerate((p1, p2, p3)):
    body += struct.pack("<IIII", 1735000000 + idx, 0, len(frame), len(frame)) + frame
Path("/lab/fixtures/arp_anomaly.pcap").write_bytes(pcap_hdr + body)
PY

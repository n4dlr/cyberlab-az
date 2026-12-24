#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import socket, struct
from pathlib import Path

payload = b"CYBERLAB-OSI-ENCAP-L7-2026"
udp = struct.pack("!HHHH", 54321, 9999, 8 + len(payload), 0) + payload
ip_hdr = struct.pack("!BBHHHBBH4s4s", 0x45, 0, 20 + len(udp), 1, 0, 64, 17, 0, socket.inet_aton("10.10.1.10"), socket.inet_aton("10.10.1.20"))
eth = bytes.fromhex("0242ac110020") + bytes.fromhex("0242ac110010") + struct.pack("!H", 0x0800)
frame = eth + ip_hdr + udp
pcap_hdr = struct.pack("<IHHIIII", 0xA1B2C3D4, 2, 4, 0, 0, 65535, 1)
pkt_hdr = struct.pack("<IIII", 1735000000, 0, len(frame), len(frame))
Path("/lab/fixtures/layered_capture.pcap").write_bytes(pcap_hdr + pkt_hdr + frame)
PY

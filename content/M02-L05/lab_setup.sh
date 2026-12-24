#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import socket, struct
from pathlib import Path

def tcp_ip_eth(sport, dport, seq, ack, flags, payload=b""):
    tcp = struct.pack("!HHIIBBHHH", sport, dport, seq, ack, 0x50, flags, 65535, 0, 0) + payload
    ip_hdr = struct.pack("!BBHHHBBH4s4s", 0x45, 0, 20 + len(tcp), 1, 0, 64, 6, 0, socket.inet_aton("10.10.2.5"), socket.inet_aton("10.10.2.9"))
    eth = bytes.fromhex("0242ac110009") + bytes.fromhex("0242ac110005") + struct.pack("!H", 0x0800)
    return eth + ip_hdr + tcp

frames = [
    tcp_ip_eth(51234, 8080, 1000, 0, 0x02),
    tcp_ip_eth(8080, 51234, 2000, 1001, 0x12),
    tcp_ip_eth(51234, 8080, 1001, 2001, 0x10),
    tcp_ip_eth(51234, 8080, 1001, 2001, 0x18, b"CYBERLAB-TCP-"),
    tcp_ip_eth(51234, 8080, 1014, 2001, 0x18, b"STREAM-REASSEMBLED-2026\n"),
    tcp_ip_eth(51234, 8080, 1038, 2001, 0x11),
]
pcap_hdr = struct.pack("<IHHIIII", 0xA1B2C3D4, 2, 4, 0, 0, 65535, 1)
body = b"".join(struct.pack("<IIII", 1735000000 + i, 0, len(f), len(f)) + f for i, f in enumerate(frames))
Path("/lab/fixtures/tcp_stream.pcap").write_bytes(pcap_hdr + body)
PY

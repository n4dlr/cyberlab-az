#!/usr/bin/env python3
"""M02-L01 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

REPORT = Path("/workspace/osi_report.json")


def verify() -> int:
    if not REPORT.exists():
        print("XƏTA: /workspace/osi_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if str(data.get("src_mac", "")).lower() != "02:42:ac:11:00:10":
        print("XƏTA: src_mac yanlışdır.", file=sys.stderr)
        return 1
    if data.get("dst_ip") != "10.10.1.20":
        print("XƏTA: dst_ip yanlışdır.", file=sys.stderr)
        return 1
    if int(data.get("dst_port", 0)) != 9999:
        print("XƏTA: dst_port yanlışdır.", file=sys.stderr)
        return 1
    if data.get("payload_flag") != "CYBERLAB-OSI-ENCAP-L7-2026":
        print("XƏTA: payload_flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L01 PCAP qat analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

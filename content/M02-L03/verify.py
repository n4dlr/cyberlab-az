#!/usr/bin/env python3
"""M02-L03 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/arp_audit.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/arp_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if str(data.get("spoofed_mac", "")).lower() != "de:ad:be:ef:13:37":
        print("XƏTA: spoofed_mac yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-ARP-SPOOF-CAUGHT-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L03 ARP anomaliyası təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M02-L06 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/dns_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/dns_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("internal_db_ip") != "10.60.0.99":
        print("XƏTA: internal_db_ip yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-DNS-AXFR-TXT-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L06 DNS zona və TXT analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

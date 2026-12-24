#!/usr/bin/env python3
"""M02-L04 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/fixed_routes.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/fixed_routes.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    routes = {r.get("dst"): r.get("via") for r in data.get("routes", [])}
    if routes.get("10.99.0.0/24") != "10.10.0.2":
        print("XƏTA: 10.99.0.0/24 üçün via '10.10.0.2' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-ROUTE-LPM-FIXED-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L04 marşrut düzəlişi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

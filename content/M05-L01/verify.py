#!/usr/bin/env python3
"""M05-L01 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/risk_register.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/risk_register.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if len(data.get("items", [])) < 4:
        print("XƏTA: Risk reyestri ən azı 4 element saxlamalıdır.", file=sys.stderr)
        return 1
    if data.get("critical_id") != "R-03" or int(data.get("max_score", 0)) != 25:
        print("XƏTA: critical_id və ya max_score yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-RISK-MATRIX-25-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M05-L01 risk reyestri və kritik risk seçimi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

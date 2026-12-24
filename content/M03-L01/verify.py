#!/usr/bin/env python3
"""M03-L01 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/win_arch_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/win_arch_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("system_sid") != "S-1-5-18":
        print("XƏTA: system_sid 'S-1-5-18' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("ads_flag") != "CYBERLAB-NTFS-ADS-STREAM-2026":
        print("XƏTA: ads_flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M03-L01 Windows arxitekturası və ADS analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

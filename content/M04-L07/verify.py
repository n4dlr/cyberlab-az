#!/usr/bin/env python3
"""M04-L07 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/asm_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/asm_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if int(data.get("pin", 0)) != 1337:
        print("XƏTA: pin 1337 olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-ASM-CMP-1337-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L07 Assembly disassembly və şərt analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

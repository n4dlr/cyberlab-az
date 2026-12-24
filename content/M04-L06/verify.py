#!/usr/bin/env python3
"""M04-L06 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

BIN = Path("/workspace/debug_target")
OUT = Path("/workspace/c_mem_report.json")


def verify() -> int:
    if not BIN.exists():
        print("XƏTA: /workspace/debug_target kompilyasiya edilmiş binarı tapılmadı.", file=sys.stderr)
        return 1

    if not OUT.exists():
        print("XƏTA: /workspace/c_mem_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if str(data.get("secret_hex", "")).lower() != "0x1337cafe":
        print("XƏTA: secret_hex '0x1337cafe' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-C-GDB-MEM-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L06 gcc kompilyasiya və gdb yaddaş analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M02-L07 lab və CTF yoxlama skripti."""

import sys
from pathlib import Path

OUT = Path("/workspace/http_flag.txt")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/http_flag.txt tapılmadı.", file=sys.stderr)
        return 1
    if OUT.read_text(encoding="utf-8").strip() != "CYBERLAB-HTTP-HEADER-2026":
        print("XƏTA: http_flag.txt yanlışdır.", file=sys.stderr)
        return 1
    print("UĞUR: M02-L07 HTTP başlıq analizi və CTF təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

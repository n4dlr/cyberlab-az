#!/usr/bin/env python3
"""M02-L05 lab və CTF yoxlama skripti."""

import sys
from pathlib import Path

FLAG_FILE = Path("/workspace/tcp_flag.txt")
NC_FILE = Path("/workspace/nc_echo.txt")


def verify() -> int:
    if not FLAG_FILE.exists():
        print("XƏTA: /workspace/tcp_flag.txt tapılmadı.", file=sys.stderr)
        return 1

    if FLAG_FILE.read_text(encoding="utf-8").strip() != "CYBERLAB-TCP-STREAM-REASSEMBLED-2026":
        print("XƏTA: tcp_flag.txt yanlışdır.", file=sys.stderr)
        return 1

    if not NC_FILE.exists() or "NC_OK" not in NC_FILE.read_text(encoding="utf-8"):
        print("XƏTA: /workspace/nc_echo.txt içində netcat sınaq nəticəsi (NC_OK) tapılmadı.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L05 netcat və TCP axın birləşdirməsi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

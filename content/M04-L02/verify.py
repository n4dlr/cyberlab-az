#!/usr/bin/env python3
"""M04-L02 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/py_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/py_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("port_open") is not True:
        print("XƏTA: port_open True olmalıdır.", file=sys.stderr)
        return 1
    if int(data.get("error_count", 0)) != 3:
        print("XƏTA: error_count 3 olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-PYTHON-API-SOCKET-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L02 Python port yoxlayıcı, log parser və API skripti təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

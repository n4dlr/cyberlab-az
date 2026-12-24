#!/usr/bin/env python3
"""M05-L03 lab və CTF yoxlama skripti."""

import json
import subprocess
import sys
from pathlib import Path

TOTP_SCRIPT = Path("/workspace/totp_demo.py")
OUT = Path("/workspace/jwt_report.json")


def verify() -> int:
    if not TOTP_SCRIPT.exists():
        print("XƏTA: /workspace/totp_demo.py tapılmadı.", file=sys.stderr)
        return 1

    res = subprocess.run(["python3", str(TOTP_SCRIPT)], capture_output=True, text=True)
    if res.returncode != 0 or len(res.stdout.strip()) != 6 or not res.stdout.strip().isdigit():
        print("XƏTA: totp_demo.py 6 rəqəmli TOTP kodu çap etməlidir.", file=sys.stderr)
        return 1

    if not OUT.exists():
        print("XƏTA: /workspace/jwt_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("vuln_reason") != "alg_none_accepted":
        print("XƏTA: vuln_reason 'alg_none_accepted' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-JWT-ALG-NONE-FIXED-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M05-L03 TOTP axını və JWT yoxlama səhvi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

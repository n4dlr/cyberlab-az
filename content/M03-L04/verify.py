#!/usr/bin/env python3
"""M03-L04 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

PS_SCRIPT = Path("/workspace/ps_audit.ps1")
REPORT = Path("/workspace/ps_report.json")


def verify() -> int:
    if not PS_SCRIPT.exists():
        print("XƏTA: /workspace/ps_audit.ps1 audit skripti tapılmadı.", file=sys.stderr)
        return 1

    ps_txt = PS_SCRIPT.read_text(encoding="utf-8")
    if "Get-Process" not in ps_txt or "Get-Service" not in ps_txt:
        print("XƏTA: ps_audit.ps1 içində Get-Process və Get-Service yoxlamaları olmalıdır.", file=sys.stderr)
        return 1

    if not REPORT.exists():
        print("XƏTA: /workspace/ps_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("flag") != "CYBERLAB-PS-4104-UTF16LE-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M03-L04 PowerShell audit skripti və 4104 de-obfuskasiyası təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

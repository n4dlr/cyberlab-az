#!/usr/bin/env python3
"""M04-L01 lab və CTF yoxlama skripti."""

import sys
from pathlib import Path

SCRIPT = Path("/workspace/backup.sh")
RES = Path("/workspace/bash_result.txt")


def verify() -> int:
    if not SCRIPT.exists():
        print("XƏTA: /workspace/backup.sh tapılmadı.", file=sys.stderr)
        return 1

    txt = SCRIPT.read_text(encoding="utf-8")
    if "set -euo pipefail" not in txt:
        print("XƏTA: backup.sh içində 'set -euo pipefail' olmalıdır.", file=sys.stderr)
        return 1

    if not RES.exists() or RES.read_text(encoding="utf-8").strip() != "CYBERLAB-BASH-STRICT-QUOTED-2026":
        print("XƏTA: /workspace/bash_result.txt düzgün yaradılmayıb.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L01 Bash strict mode və quoting təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

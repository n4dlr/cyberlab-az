#!/usr/bin/env python3
"""M03-L02 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/registry_audit.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/registry_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("suspicious_key") != "UpdaterSvcHost":
        print("XƏTA: suspicious_key yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-REG-RUN-PERSIST-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M03-L02 Registry və Autoruns təhlili təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

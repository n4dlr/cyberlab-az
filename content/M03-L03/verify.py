#!/usr/bin/env python3
"""M03-L03 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/evtx_audit.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/evtx_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("attacker_ip") != "10.88.14.9" or data.get("compromised_user") != "svc_backup":
        print("XƏTA: attacker_ip və ya compromised_user yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-EVTX-4625-4624-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M03-L03 EVTX analizi və korrelyasiyası təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M03-L05 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/ad_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/ad_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("domain") != "cyberlab.local":
        print("XƏTA: domain 'cyberlab.local' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("spn_account") != "svc_vault":
        print("XƏTA: spn_account 'svc_vault' olmalıdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-AD-LDAP-SAMBA-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M03-L05 Active Directory və LDAP sorğusu təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

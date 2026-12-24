#!/usr/bin/env python3
"""M04-L03 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/sql_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/sql_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if int(data.get("active_users_count", 0)) != 4:
        print("XƏTA: active_users_count 4 olmalıdır.", file=sys.stderr)
        return 1
    if data.get("lead_username") != "b_lead" or data.get("flag") != "CYBERLAB-SQL-INNER-JOIN-2026":
        print("XƏTA: lead_username və ya flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L03 SQL JOIN və parametrli sorğu təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

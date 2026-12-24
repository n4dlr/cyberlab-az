#!/usr/bin/env python3
"""M05-L05 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

OUT = Path("/workspace/cloud_report.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/cloud_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("open_bucket") != "corp-public-backup-leak":
        print("XƏTA: open_bucket yanlışdır.", file=sys.stderr)
        return 1
    if data.get("critical_cve") != "CVE-2025-9999":
        print("XƏTA: critical_cve yanlışdır.", file=sys.stderr)
        return 1
    if data.get("flag") != "CYBERLAB-CLOUD-OPEN-BUCKET-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M05-L05 image skanı və açıq bucket auditi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

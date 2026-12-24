#!/usr/bin/env python3
"""M01-L05 lab və CTF yoxlama skripti."""

import hashlib
import json
import sys
from pathlib import Path

REPORT = Path("/workspace/archive_report.json")
FLAG_OUT = Path("/workspace/unpacked/flag.txt")
EXPECTED_FLAG = "CYBERLAB-TAR-CHAIN-XZ-BZ2-GZ-2026"


def verify() -> int:
    if not FLAG_OUT.exists():
        print("XƏTA: /workspace/unpacked/flag.txt tapılmadı.", file=sys.stderr)
        return 1

    flag_val = FLAG_OUT.read_text(encoding="utf-8").strip()
    if flag_val != EXPECTED_FLAG:
        print("XƏTA: flag.txt məzmunu yanlışdır.", file=sys.stderr)
        return 1

    if not REPORT.exists():
        print("XƏTA: /workspace/archive_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    expected_sha = hashlib.sha256(FLAG_OUT.read_bytes()).hexdigest()
    if data.get("flag") != EXPECTED_FLAG or data.get("sha256") != expected_sha:
        print("XƏTA: archive_report.json daxilində flag və ya sha256 yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L05 arxiv zənciri və SHA256 yoxlaması təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

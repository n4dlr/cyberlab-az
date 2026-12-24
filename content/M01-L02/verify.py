#!/usr/bin/env python3
"""M01-L02 lab üçün 1200 sətirlik sintetik log yaradan və nəticəni yoxlayan skript."""

import json
import sys
from pathlib import Path

LOG_FIXTURE = Path("/lab/fixtures/events.log")
SUMMARY = Path("/workspace/log_summary.json")
FLAG_OUT = Path("/workspace/extracted_flag.txt")
EXPECTED_TOKEN = "CYBERLAB-AWK-REGEX-1000"


def verify() -> int:
    if not SUMMARY.exists() or not FLAG_OUT.exists():
        print("XƏTA: /workspace/log_summary.json və ya /workspace/extracted_flag.txt tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(SUMMARY.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("top_attacker_ip") != "10.99.44.77" or int(data.get("fail_count", 0)) != 37:
        print("XƏTA: top_attacker_ip və ya fail_count yanlışdır.", file=sys.stderr)
        return 1

    token = FLAG_OUT.read_text(encoding="utf-8").strip()
    if token != EXPECTED_TOKEN:
        print("XƏTA: extracted_flag.txt gözlənilən tokenlə uyğun deyil.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L02 mətn emalı və log filtrləmə təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

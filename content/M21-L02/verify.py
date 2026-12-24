#!/usr/bin/env python3
"""M21-L02 verify: checks student extracted INTERNAL_VAULT secret via live SQLi on http://127.0.0.1:8088."""
import pathlib, sys

ans_path = pathlib.Path("/lab/workspace/answer.txt")
if not ans_path.exists():
    print("FAIL: /lab/workspace/answer.txt tapilmadi.")
    sys.exit(1)

got = ans_path.read_text(encoding="utf-8").strip()
if "FLAG{real_sqli_sqlite_lab}" not in got:
    print("FAIL: Live SQLi neticesi (/search?q=...) ile duzgun flag cixarilmayib.")
    sys.exit(1)

print("PASS: Live SQL Injection yoxlamasi ugurla kecdi!")
sys.exit(0)

#!/usr/bin/env python3
"""M21-L05 verify: checks student read bob_admin's note via live IDOR on http://127.0.0.1:8088."""
import pathlib, sys

ans_path = pathlib.Path("/lab/workspace/answer.txt")
if not ans_path.exists():
    print("FAIL: /lab/workspace/answer.txt tapilmadi.")
    sys.exit(1)

got = ans_path.read_text(encoding="utf-8").strip()
if "FLAG{real_idor_bola_lab}" not in got:
    print("FAIL: Live IDOR neticesi (/api/notes?id=...) ile duzgun flag cixarilmayib.")
    sys.exit(1)

print("PASS: Live IDOR/BOLA yoxlamasi ugurla kecdi!")
sys.exit(0)

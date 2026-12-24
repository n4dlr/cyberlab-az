#!/usr/bin/env python3
import pathlib, sys
p = pathlib.Path("/lab/workspace/answer.txt")
if not p.exists():
    print("FAIL: /lab/workspace/answer.txt tapilmadi.")
    sys.exit(1)
got = p.read_text(encoding="utf-8").strip()
if got != "CYBERLAB-CAPSTONE-2026-AZ":
    print("FAIL: gozlenilen deyerle uygun gelmir.")
    sys.exit(1)
print("PASS: Butun yoxlamalar ugurla kecdi!")
sys.exit(0)

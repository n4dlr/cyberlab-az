#!/usr/bin/env python3
import pathlib, sys

ans_path = pathlib.Path("/lab/workspace/answer.txt")
if not ans_path.exists():
    print("FAIL: /lab/workspace/answer.txt tapilmadi.")
    sys.exit(1)

got = ans_path.read_text(encoding="utf-8").strip()
expected = "executive_summary,finding,evidence,cvss,remediation,retest"
if got != expected:
    print(f"FAIL: gozlenilen deyerle uygun gelmir (uzunluq={len(got)}).")
    sys.exit(1)

print("PASS: Butun yoxlamalar ugurla kecdi!")
sys.exit(0)

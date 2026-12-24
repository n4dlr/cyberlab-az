#!/usr/bin/env python3
"""M05-L04 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

TM = Path("/workspace/threat_model.json")
MAP = Path("/workspace/attack_map.json")


def verify() -> int:
    if not TM.exists() or not MAP.exists():
        print("XƏTA: /workspace/threat_model.json və ya /workspace/attack_map.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        tm = json.loads(TM.read_text(encoding="utf-8"))
        am = json.loads(MAP.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    required_stride = {"Spoofing", "Tampering", "Repudiation", "Information Disclosure", "Denial of Service", "Elevation of Privilege"}
    if not required_stride.issubset(set(tm.keys())):
        print("XƏTA: STRIDE threat modelində bütün 6 kateqoriya olmalıdır.", file=sys.stderr)
        return 1

    if am.get("mapping") != ["T1566", "T1059.001", "T1053.005"]:
        print("XƏTA: ATT&CK mapping ['T1566', 'T1059.001', 'T1053.005'] olmalıdır.", file=sys.stderr)
        return 1
    if am.get("flag") != "CYBERLAB-MITRE-STRIDE-MAP-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M05-L04 STRIDE threat model və MITRE ATT&CK xəritələməsi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

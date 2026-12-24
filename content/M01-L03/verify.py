#!/usr/bin/env python3
"""M01-L03 lab və CTF yoxlama skripti."""

import json
import stat
import sys
from pathlib import Path

BASE = Path("/workspace/fixed_perms")
REPORT = Path("/workspace/perms_report.json")
EXPECTED_FLAG = "CYBERLAB-ACL-GROUP-PERM-2026"


def verify() -> int:
    key = BASE / "private.key"
    script = BASE / "run_audit.sh"
    drop = BASE / "shared_drop"

    for path in (key, script, drop):
        if not path.exists():
            print(f"XƏTA: {path} tapılmadı.", file=sys.stderr)
            return 1

    if stat.S_IMODE(key.stat().st_mode) != 0o600:
        print("XƏTA: private.key icazəsi 0600 olmalıdır.", file=sys.stderr)
        return 1
    if stat.S_IMODE(script.stat().st_mode) != 0o750:
        print("XƏTA: run_audit.sh icazəsi 0750 olmalıdır.", file=sys.stderr)
        return 1
    if stat.S_IMODE(drop.stat().st_mode) != 0o1770:
        print("XƏTA: shared_drop icazəsi 1770 (sticky bit) olmalıdır.", file=sys.stderr)
        return 1

    if not REPORT.exists():
        print("XƏTA: /workspace/perms_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if str(data.get("flag", "")).strip() != EXPECTED_FLAG:
        print("XƏTA: flag dəyəri yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L03 icazələr, sticky bit və ACL tapşırığı təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

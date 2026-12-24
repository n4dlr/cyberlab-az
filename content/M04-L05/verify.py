#!/usr/bin/env python3
"""M04-L05 lab və CTF yoxlama skripti."""

import json
import subprocess
import sys
from pathlib import Path

REPO = Path("/workspace/conflict_repo")
OUT = Path("/workspace/git_report.json")


def verify() -> int:
    if not (REPO / ".git").is_dir():
        print("XƏTA: /workspace/conflict_repo Git repozitoriyası tapılmadı.", file=sys.stderr)
        return 1

    status = subprocess.check_output(["git", "-C", str(REPO), "status", "--porcelain"], text=True).strip()
    if status:
        print("XƏTA: Repozitoriyada həll edilməmiş konflikt və ya commit olunmamış dəyişiklik var.", file=sys.stderr)
        return 1

    commits = int(subprocess.check_output(["git", "-C", str(REPO), "rev-list", "--count", "HEAD"], text=True).strip())
    if commits < 3:
        print("XƏTA: Merge commit-i daxil ən azı 3 commit olmalıdır.", file=sys.stderr)
        return 1

    if not OUT.exists():
        print("XƏTA: /workspace/git_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("flag") != "CYBERLAB-GIT-HISTORY-LEAK-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L05 Git konflikt həlli və tarix sızması auditi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

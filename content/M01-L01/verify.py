#!/usr/bin/env python3
"""M01-L01 lab və CTF yoxlama skripti."""

import json
import os
import sys
from pathlib import Path

REPORT = Path("/workspace/nav_report.json")
SYMLINK = Path("/workspace/link_to_hosts")
FIXTURE_FLAG = Path("/lab/fixtures/deep/.hidden_dir/.vault_flag.txt")


def verify() -> int:
    if not SYMLINK.is_symlink() or os.path.realpath(SYMLINK) != "/etc/hosts":
        print("XƏTA: /workspace/link_to_hosts /etc/hosts-a işarə edən symlink deyil.", file=sys.stderr)
        return 1

    if not REPORT.exists():
        print("XƏTA: /workspace/nav_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    expected_inode = os.stat("/etc/hosts").st_ino
    if int(data.get("hosts_inode", -1)) != expected_inode:
        print(f"XƏTA: hosts_inode yanlışdır (gözlənilən {expected_inode}).", file=sys.stderr)
        return 1

    if data.get("symlink_target") != "/etc/hosts":
        print("XƏTA: symlink_target '/etc/hosts' olmalıdır.", file=sys.stderr)
        return 1

    expected_secret = (
        FIXTURE_FLAG.read_text(encoding="utf-8").strip()
        if FIXTURE_FLAG.exists()
        else "CYBERLAB-FHS-DEEP-VAULT-2026"
    )
    if str(data.get("hidden_secret", "")).strip() != expected_secret:
        print("XƏTA: hidden_secret yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L01 fayl sistemi və gizli fayl axtarışı təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

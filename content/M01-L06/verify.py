#!/usr/bin/env python3
"""M01-L06 lab və CTF yoxlama skripti."""

import json
import stat
import sys
from pathlib import Path

PRIV_KEY = Path("/workspace/student_ed25519")
PUB_KEY = Path("/workspace/student_ed25519.pub")
HARDENED = Path("/workspace/hardened_sshd_config")
AUDIT = Path("/workspace/sshd_audit.json")


def verify() -> int:
    if not PRIV_KEY.exists() or not PUB_KEY.exists():
        print("XƏTA: /workspace/student_ed25519(.pub) açar cütü tapılmadı.", file=sys.stderr)
        return 1

    if stat.S_IMODE(PRIV_KEY.stat().st_mode) != 0o600:
        print("XƏTA: student_ed25519 icazəsi 0600 olmalıdır.", file=sys.stderr)
        return 1

    if "ssh-ed25519" not in PUB_KEY.read_text(encoding="utf-8"):
        print("XƏTA: Açıq açar Ed25519 formatında deyil.", file=sys.stderr)
        return 1

    if not HARDENED.exists():
        print("XƏTA: /workspace/hardened_sshd_config tapılmadı.", file=sys.stderr)
        return 1

    cfg = HARDENED.read_text(encoding="utf-8")
    for req in ("PermitRootLogin no", "PasswordAuthentication no", "PermitEmptyPasswords no", "PubkeyAuthentication yes"):
        if req not in cfg:
            print(f"XƏTA: hardened_sshd_config içində '{req}' yoxdur.", file=sys.stderr)
            return 1

    if not AUDIT.exists():
        print("XƏTA: /workspace/sshd_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        audit = json.loads(AUDIT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if audit.get("flag") != "CYBERLAB-SSHD-HARDENED-2026":
        print("XƏTA: audit flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L06 SSH açar cütü və sshd sərtləşdirməsi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M01-L04 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

SERVICE_OUT = Path("/workspace/fixed_app.service")
AUDIT_OUT = Path("/workspace/cron_audit.json")


def verify() -> int:
    if not SERVICE_OUT.exists():
        print("XƏTA: /workspace/fixed_app.service tapılmadı.", file=sys.stderr)
        return 1

    svc = SERVICE_OUT.read_text(encoding="utf-8")
    if "User=student" not in svc or "ExecStart=/usr/bin/python3 /workspace/app_worker.py" not in svc:
        print("XƏTA: fixed_app.service içində User=student və ya düzgün ExecStart yoxdur.", file=sys.stderr)
        return 1
    if "NoNewPrivileges=true" not in svc:
        print("XƏTA: fixed_app.service içində NoNewPrivileges=true sərtləşdirməsi əlavə edilməyib.", file=sys.stderr)
        return 1

    if not AUDIT_OUT.exists():
        print("XƏTA: /workspace/cron_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        audit = json.loads(AUDIT_OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if audit.get("suspicious_script") != "/tmp/.kworker_persist.sh":
        print("XƏTA: suspicious_script yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M01-L04 servis bərpası və şübhəli cron aşkarlanması təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

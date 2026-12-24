#!/usr/bin/env python3
"""M00-L04 lab və CTF yoxlama skripti."""

import json
import subprocess
import sys
from pathlib import Path

BASE_IMG = Path("/workspace/vm_base.qcow2")
OVERLAY_IMG = Path("/workspace/vm_overlay.qcow2")
CFG_PATH = Path("/workspace/vm_lab.json")


def verify() -> int:
    if not BASE_IMG.exists() or not OVERLAY_IMG.exists():
        print("XƏTA: vm_base.qcow2 və ya vm_overlay.qcow2 tapılmadı.", file=sys.stderr)
        return 1

    try:
        info = json.loads(
            subprocess.check_output(
                ["qemu-img", "info", "--output=json", str(OVERLAY_IMG)],
                text=True,
            )
        )
    except Exception as exc:
        print(f"XƏTA: qemu-img info uğursuz oldu: {exc}", file=sys.stderr)
        return 1

    if info.get("format") != "qcow2":
        print("XƏTA: Overlay formatı qcow2 olmalıdır.", file=sys.stderr)
        return 1
    if info.get("backing-filename") != str(BASE_IMG):
        print(f"XƏTA: Backing fayl {BASE_IMG} olmalıdır.", file=sys.stderr)
        return 1
    if info.get("backing-filename-format") != "qcow2":
        print("XƏTA: Backing format (-F qcow2) açıq göstərilməyib.", file=sys.stderr)
        return 1

    if not CFG_PATH.exists():
        print("XƏTA: /workspace/vm_lab.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        cfg = json.loads(CFG_PATH.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: vm_lab.json oxunmadı: {exc}", file=sys.stderr)
        return 1

    if cfg.get("network_mode") != "isolated_internal":
        print("XƏTA: Şəbəkə rejimi isolated_internal olmalıdır.", file=sys.stderr)
        return 1
    if cfg.get("internet_access") is not False:
        print("XƏTA: internet_access false olmalıdır.", file=sys.stderr)
        return 1
    if int(cfg.get("mem_limit_mb", 0)) > 512 or int(cfg.get("mem_limit_mb", 0)) < 64:
        print("XƏTA: mem_limit_mb 64..512 aralığında olmalıdır.", file=sys.stderr)
        return 1

    print("UĞUR: M00-L04 virtualizasiya və izolyasiya labı təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

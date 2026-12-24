#!/usr/bin/env python3
"""M00-L03 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

IMG_PATH = Path("/workspace/boot_lab.img")
AUDIT_PATH = Path("/workspace/boot_audit.json")


def verify() -> int:
    if not IMG_PATH.exists():
        print("XƏTA: /workspace/boot_lab.img tapılmadı.", file=sys.stderr)
        return 1

    data = IMG_PATH.read_bytes()
    if len(data) < 2048:
        print("XƏTA: Disk imici çox kiçikdir.", file=sys.stderr)
        return 1

    # Protective MBR signature at offset 510 and GPT header signature at offset 512 (LBA 1)
    if data[510:512] != b"\x55\xaa":
        print("XƏTA: MBR imza baytları (0x55AA) tapılmadı.", file=sys.stderr)
        return 1
    if data[512:520] != b"EFI PART":
        print("XƏTA: GPT başlığı (EFI PART) LBA 1-də tapılmadı.", file=sys.stderr)
        return 1

    if not AUDIT_PATH.exists():
        print("XƏTA: /workspace/boot_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        audit = json.loads(AUDIT_PATH.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    expected_stages = ["firmware", "bootloader", "kernel", "init"]
    if audit.get("stages") != expected_stages or int(audit.get("init_pid", 0)) != 1:
        print("XƏTA: Boot mərhələləri və ya init_pid düzgün deyil.", file=sys.stderr)
        return 1

    print("UĞUR: M00-L03 GPT disk imici və boot mərhələsi auditi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

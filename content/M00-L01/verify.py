#!/usr/bin/env python3
"""M00-L01 lab və CTF yoxlama skripti."""

import json
import os
import subprocess
import sys
from pathlib import Path

REPORT_PATH = Path("/workspace/report.json")


def verify() -> int:
    if not REPORT_PATH.exists():
        print("XƏTA: /workspace/report.json faylı tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(REPORT_PATH.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON formatı yanlışdır: {exc}", file=sys.stderr)
        return 1

    required = {"cpu_count", "mem_total_kb", "root_fs_type"}
    if not required.issubset(data.keys()):
        print(f"XƏTA: Çatışmayan açarlar: {required - set(data.keys())}", file=sys.stderr)
        return 1

    actual_cpu = os.cpu_count()
    mem_line = next(
        (line for line in Path("/proc/meminfo").read_text().splitlines() if line.startswith("MemTotal:")),
        "",
    )
    actual_mem_kb = int(mem_line.split()[1]) if mem_line else 0
    actual_fs = subprocess.check_output(["df", "-PT", "/"], text=True).splitlines()[1].split()[1]

    if int(data["cpu_count"]) != actual_cpu:
        print(f"XƏTA: cpu_count yanlışdır (gözlənilən {actual_cpu}).", file=sys.stderr)
        return 1
    if int(data["mem_total_kb"]) != actual_mem_kb:
        print(f"XƏTA: mem_total_kb yanlışdır (gözlənilən {actual_mem_kb}).", file=sys.stderr)
        return 1
    if str(data["root_fs_type"]) != actual_fs:
        print(f"XƏTA: root_fs_type yanlışdır (gözlənilən {actual_fs}).", file=sys.stderr)
        return 1

    print("UĞUR: M00-L01 sistem auditi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

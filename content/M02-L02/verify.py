#!/usr/bin/env python3
"""M02-L02 lab və CTF yoxlama skripti."""

import ipaddress
import json
import sys
from pathlib import Path

OUT = Path("/workspace/subnet_plan.json")


def verify() -> int:
    if not OUT.exists():
        print("XƏTA: /workspace/subnet_plan.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    expected_subnets = [str(s) for s in ipaddress.ip_network("10.42.8.0/24").subnets(new_prefix=26)]
    if data.get("subnets") != expected_subnets:
        print("XƏTA: subnets siyahısı düzgün /26 bölgüsü deyil.", file=sys.stderr)
        return 1
    if int(data.get("usable_hosts_per_subnet", 0)) != 62:
        print("XƏTA: usable_hosts_per_subnet 62 olmalıdır.", file=sys.stderr)
        return 1
    if data.get("target_ip") != "10.42.8.149" or data.get("flag") != "CYBERLAB-SUBNET-CIDR26-2026":
        print("XƏTA: target_ip və ya flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L02 subnetting və hedef host yoxlaması təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M02-L08 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

NFT_OUT = Path("/workspace/hardened_firewall.nft")
AUDIT = Path("/workspace/fw_audit.json")


def verify() -> int:
    if not NFT_OUT.exists():
        print("XƏTA: /workspace/hardened_firewall.nft tapılmadı.", file=sys.stderr)
        return 1

    txt = NFT_OUT.read_text(encoding="utf-8")
    for req in ("policy drop;", "ct state established,related accept", 'iif "lo" accept', "tcp dport 8443 accept"):
        if req not in txt:
            print(f"XƏTA: '{req}' qaydası əskikdir.", file=sys.stderr)
            return 1
    if "tcp dport 8443 drop" in txt:
        print("XƏTA: Bloklayan 'tcp dport 8443 drop' sətri hələ də qalıb.", file=sys.stderr)
        return 1

    if not AUDIT.exists():
        print("XƏTA: /workspace/fw_audit.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(AUDIT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("flag") != "CYBERLAB-NFT-DENY-DEFAULT-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M02-L08 deny-by-default firewall qaydaları təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

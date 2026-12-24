#!/usr/bin/env python3
"""M05-L02 lab və CTF yoxlama skripti."""

import json
import subprocess
import sys
from pathlib import Path

CA_CRT = Path("/workspace/ca.crt")
SRV_CRT = Path("/workspace/server.crt")
OUT = Path("/workspace/crypto_report.json")


def verify() -> int:
    if not CA_CRT.exists() or not SRV_CRT.exists():
        print("XƏTA: /workspace/ca.crt və ya /workspace/server.crt tapılmadı.", file=sys.stderr)
        return 1

    res = subprocess.run(
        ["openssl", "verify", "-CAfile", str(CA_CRT), str(SRV_CRT)],
        capture_output=True,
        text=True,
    )
    if res.returncode != 0:
        print(f"XƏTA: Sertifikat CA tərəfindən təsdiqlənmədi: {res.stderr}", file=sys.stderr)
        return 1

    if not OUT.exists():
        print("XƏTA: /workspace/crypto_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("flag") != "CYBERLAB-CRYPTO-PKI-XOR-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M05-L02 OpenSSL CA/PKI və zəif şifrə açılması təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

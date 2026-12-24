#!/usr/bin/env python3
"""M00-L02 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

CONV_PATH = Path("/workspace/conversions.json")
DECODED_PATH = Path("/workspace/decoded.txt")
EXPECTED_SECRET = "CYBERLAB-ENCODING-OK-2026"


def verify() -> int:
    if not CONV_PATH.exists():
        print("XƏTA: /workspace/conversions.json tapılmadı.", file=sys.stderr)
        return 1
    if not DECODED_PATH.exists():
        print("XƏTA: /workspace/decoded.txt tapılmadı.", file=sys.stderr)
        return 1

    try:
        conv = json.loads(CONV_PATH.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxuna bilmədi: {exc}", file=sys.stderr)
        return 1

    if conv.get("dec_213_bin") != "11010101":
        print("XƏTA: dec_213_bin yanlışdır.", file=sys.stderr)
        return 1
    if int(conv.get("hex_cafe_int", -1)) != 0xCAFE:
        print("XƏTA: hex_cafe_int yanlışdır.", file=sys.stderr)
        return 1
    if str(conv.get("little_endian_hex", "")).lower() != "44332211":
        print("XƏTA: little_endian_hex yanlışdır.", file=sys.stderr)
        return 1

    decoded = DECODED_PATH.read_text(encoding="utf-8").strip()
    if decoded != EXPECTED_SECRET:
        print("XƏTA: /workspace/decoded.txt gözlənilən mətnlə uyğun deyil.", file=sys.stderr)
        return 1

    print("UĞUR: M00-L02 çevirmə və dekodlaşdırma tapşırığı təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

#!/usr/bin/env python3
"""M04-L04 lab və CTF yoxlama skripti."""

import json
import sys
from pathlib import Path

HTML = Path("/workspace/spa_demo.html")
OUT = Path("/workspace/js_report.json")


def verify() -> int:
    if not HTML.exists():
        print("XƏTA: /workspace/spa_demo.html tapılmadı.", file=sys.stderr)
        return 1

    html_txt = HTML.read_text(encoding="utf-8")
    if "textContent" not in html_txt or "innerHTML" in html_txt:
        print("XƏTA: spa_demo.html textContent işlətməli və innerHTML işlətməməlidir.", file=sys.stderr)
        return 1

    if not OUT.exists():
        print("XƏTA: /workspace/js_report.json tapılmadı.", file=sys.stderr)
        return 1

    try:
        data = json.loads(OUT.read_text(encoding="utf-8"))
    except Exception as exc:
        print(f"XƏTA: JSON oxunmadı: {exc}", file=sys.stderr)
        return 1

    if data.get("flag") != "CYBERLAB-JS-SOP-CORS-2026":
        print("XƏTA: flag yanlışdır.", file=sys.stderr)
        return 1

    print("UĞUR: M04-L04 təhlükəsiz SPA və frontend sirr analizi təsdiqləndi!")
    return 0


if __name__ == "__main__":
    sys.exit(verify())

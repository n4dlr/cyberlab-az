#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
from pathlib import Path
lines = []
for i in range(1, 1201):
    if i <= 37:
        lines.append(f"2026-12-24T10:00:{i%60:02d}Z AUTH_FAIL src=10.99.44.77 user=admin")
    elif i == 742:
        lines.append("2026-12-24T10:12:22Z AUDIT_NOTE SECRET_TOKEN=CYBERLAB-AWK-REGEX-1000")
    elif i % 10 == 0:
        lines.append(f"2026-12-24T10:05:{i%60:02d}Z AUTH_FAIL src=10.10.1.{((i//10)%5)+1} user=guest")
    else:
        lines.append(f"2026-12-24T10:05:{i%60:02d}Z HTTP_OK src=10.20.0.{(i%20)+1} status=200")
Path("/lab/fixtures/events.log").write_text("\n".join(lines) + "\n", encoding="utf-8")
PY

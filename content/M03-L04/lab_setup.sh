#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import base64, json
from pathlib import Path

cmd = 'Write-Output "CYBERLAB-PS-4104-UTF16LE-2026"'
enc = base64.b64encode(cmd.encode("utf-16-le")).decode("ascii")
Path("/lab/fixtures/ps_4104_obfuscated.json").write_text(json.dumps({
    "event_id": 4104,
    "host": "WS-FINANCE-02",
    "encoded_command": enc,
}, indent=2))
PY

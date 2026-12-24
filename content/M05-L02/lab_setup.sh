#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import json
from pathlib import Path

plain = b"FLAG=CYBERLAB-CRYPTO-PKI-XOR-2026"
key = 0x5A
ct = bytes(b ^ key for b in plain).hex()
Path("/lab/fixtures/weak_cipher.json").write_text(json.dumps({
    "algorithm": "single-byte-xor",
    "ciphertext_hex": ct,
}, indent=2))
PY

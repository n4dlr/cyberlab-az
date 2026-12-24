#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'PY' > /lab/fixtures/jwt_validator.py
import base64, hashlib, hmac, json

SECRET = b"cyberlab-jwt-secret-key"

def b64u_decode(seg: str) -> bytes:
    return base64.urlsafe_b64decode(seg + "=" * (-len(seg) % 4))

def verify_jwt_buggy(token: str) -> dict:
    h_b64, p_b64, sig_b64 = token.split(".")
    header = json.loads(b64u_decode(h_b64))
    payload = json.loads(b64u_decode(p_b64))
    if header.get("alg") == "none":
        # ZƏİFLİK: imzasız tokeni qəbul edir!
        return payload
    expected = hmac.new(SECRET, f"{h_b64}.{p_b64}".encode(), hashlib.sha256).digest()
    if hmac.compare_digest(expected, b64u_decode(sig_b64)):
        return payload
    raise ValueError("Invalid signature")
PY

python3 - <<'PY'
import base64, json
from pathlib import Path

def b64u(obj: dict) -> str:
    return base64.urlsafe_b64encode(json.dumps(obj).encode()).decode().rstrip("=")

sample = f"{b64u({'alg':'HS256','typ':'JWT'})}.{b64u({'sub':'student','role':'student'})}.invalidsig"
Path("/lab/fixtures/jwt_lab.json").write_text(json.dumps({
    "sample_token": sample,
    "flag": "CYBERLAB-JWT-ALG-NONE-FIXED-2026",
}, indent=2))
PY

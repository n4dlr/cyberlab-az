# M05-L02 İstinad Həll (Solution)

```bash
openssl req -x509 -newkey rsa:2048 -nodes -keyout /workspace/ca.key -out /workspace/ca.crt -days 30 -subj "/CN=CyberLab Root CA"
openssl req -newkey rsa:2048 -nodes -keyout /workspace/server.key -out /workspace/server.csr -subj "/CN=lab.cyberlab.local"
openssl x509 -req -in /workspace/server.csr -CA /workspace/ca.crt -CAkey /workspace/ca.key -CAcreateserial -out /workspace/server.crt -days 30

python3 - <<'PY'
import json
from pathlib import Path

ct = bytes.fromhex(json.loads(Path("/lab/fixtures/weak_cipher.json").read_text())["ciphertext_hex"])
for k in range(256):
    pt = bytes(b ^ k for b in ct)
    if b"CYBERLAB-" in pt:
        flag = pt.decode().split("FLAG=")[1]
        Path("/workspace/crypto_report.json").write_text(json.dumps({"xor_key": hex(k), "flag": flag}, indent=2))
        break
PY
python3 /lab/verify.py
```

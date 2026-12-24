# M05-L04 İstinad Həll (Solution)

```bash
cat <<'JSON' > /workspace/threat_model.json
{
  "Spoofing": "MFA + Argon2id",
  "Tampering": "HMAC-SHA256",
  "Repudiation": "Audit Logs",
  "Information Disclosure": "TLS 1.3 + RBAC",
  "Denial of Service": "Rate Limit",
  "Elevation of Privilege": "Least Privilege"
}
JSON

python3 - <<'PY'
import json
from pathlib import Path
src = json.loads(Path("/lab/fixtures/incident_trace.json").read_text())
Path("/workspace/attack_map.json").write_text(json.dumps({
    "mapping": [s["expected_technique"] for s in src["steps"]],
    "flag": src["flag"],
}, indent=2))
PY
python3 /lab/verify.py
```

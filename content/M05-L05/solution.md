# M05-L05 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json
from pathlib import Path

sbom = json.loads(Path("/lab/fixtures/image_sbom.json").read_text())
crit = next(v["cve"] for v in sbom["vulnerabilities"] if v["severity"] == "CRITICAL")

buckets = json.loads(Path("/lab/fixtures/s3_buckets.json").read_text())
pub = next(b for b in buckets if b["public_read"])
flag = next(iter(pub["objects"].values()))

Path("/workspace/cloud_report.json").write_text(json.dumps({
    "open_bucket": pub["bucket"],
    "critical_cve": crit,
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

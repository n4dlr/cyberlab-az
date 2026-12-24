# M05-L01 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json
from pathlib import Path

items = json.loads(Path("/lab/fixtures/risk_scenarios.json").read_text())
for item in items:
    item["score"] = item["likelihood"] * item["impact"]
top = max(items, key=lambda x: x["score"])

Path("/workspace/risk_register.json").write_text(json.dumps({
    "items": items,
    "critical_id": top["id"],
    "max_score": top["score"],
    "flag": top["flag"],
}, indent=2))
PY
python3 /lab/verify.py
```

# M02-L04 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json
from pathlib import Path
data = json.loads(Path("/lab/fixtures/routing_table.json").read_text())
for r in data["routes"]:
    if r["dst"] == "10.99.0.0/24":
        r["via"] = "10.10.0.2"
Path("/workspace/fixed_routes.json").write_text(json.dumps(data, indent=2))
PY
python3 /lab/verify.py
```

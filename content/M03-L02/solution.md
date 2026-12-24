# M03-L02 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json, re
from pathlib import Path

autoruns = json.loads(Path("/lab/fixtures/autoruns_export.json").read_text())
suspicious = next(a for a in autoruns if not a["verified"])
reg_text = Path("/lab/fixtures/registry_export.reg").read_text()
flag = re.search(r"CYBERLAB-[A-Z0-9-]+", reg_text).group(0)

Path("/workspace/registry_audit.json").write_text(json.dumps({
    "suspicious_key": suspicious["entry"],
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

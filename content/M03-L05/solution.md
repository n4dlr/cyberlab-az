# M03-L05 İstinad Həll (Solution)

```bash
python3 /lab/fixtures/ldap_sim.py --filter "(objectClass=user)"
python3 - <<'PY'
import json, re
from pathlib import Path
ldif = Path("/lab/fixtures/ad_directory.ldif").read_text()
flag = re.search(r"CYBERLAB-[A-Z0-9-]+", ldif).group(0)
Path("/workspace/ad_report.json").write_text(json.dumps({
    "domain": "cyberlab.local",
    "spn_account": "svc_vault",
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

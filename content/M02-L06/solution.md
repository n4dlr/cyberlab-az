# M02-L06 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json, re
from pathlib import Path
zone = Path("/lab/fixtures/dns_zone.txt").read_text()
db_ip = re.search(r"internal-db\s+IN\s+A\s+(\S+)", zone).group(1)
flag = re.search(r'flag=([A-Z0-9-]+)', zone).group(1)
Path("/workspace/dns_report.json").write_text(json.dumps({
    "internal_db_ip": db_ip,
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

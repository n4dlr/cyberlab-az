# M01-L03 İstinad Həll (Solution)

```bash
cp -r /lab/fixtures/broken_perms /workspace/fixed_perms
chmod 0600 /workspace/fixed_perms/private.key
chmod 0750 /workspace/fixed_perms/run_audit.sh
chmod 1770 /workspace/fixed_perms/shared_drop
FLAG=$(cat /lab/fixtures/group_vault/secret.txt)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/perms_report.json").write_text(json.dumps({"flag": "${FLAG}".strip()}, indent=2))
PY
python3 /lab/verify.py
```

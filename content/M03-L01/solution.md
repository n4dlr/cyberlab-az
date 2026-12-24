# M03-L01 İstinad Həll (Solution)

```bash
FLAG=$(python3 /lab/fixtures/ntfs_sim.py --stream secret_ads)
python3 - <<PY
import json
from pathlib import Path
meta = json.loads(Path("/lab/fixtures/ntfs_meta.json").read_text())
Path("/workspace/win_arch_report.json").write_text(json.dumps({
    "system_sid": meta["accounts"]["SYSTEM"],
    "ads_flag": "${FLAG}".strip(),
}, indent=2))
PY
python3 /lab/verify.py
```

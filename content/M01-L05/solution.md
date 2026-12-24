# M01-L05 İstinad Həll (Solution)

```bash
mkdir -p /workspace/unpacked
tar -xf /lab/fixtures/chain_step1.tar.xz -C /workspace/unpacked
tar -xf /workspace/unpacked/step2.tar.bz2 -C /workspace/unpacked
tar -xf /workspace/unpacked/step3.tar.gz -C /workspace/unpacked
SHA=$(sha256sum /workspace/unpacked/flag.txt | awk '{print $1}')
FLAG=$(cat /workspace/unpacked/flag.txt)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/archive_report.json").write_text(json.dumps({
    "flag": "${FLAG}".strip(),
    "sha256": "${SHA}",
}, indent=2))
PY
python3 /lab/verify.py
```

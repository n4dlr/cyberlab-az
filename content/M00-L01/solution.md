# M00-L01 İstinad Həll (Solution)

> Bu bölmə yalnız lab/tapşırıq tamamlandıqdan sonra istinad üçün nəzərdə tutulub.

```bash
python3 - <<'PY'
import json, os, subprocess
from pathlib import Path

mem_kb = int([l for l in Path("/proc/meminfo").read_text().splitlines() if l.startswith("MemTotal:")][0].split()[1])
fs_type = subprocess.check_output(["df", "-PT", "/"], text=True).splitlines()[1].split()[1]

Path("/workspace/report.json").write_text(json.dumps({
    "cpu_count": os.cpu_count(),
    "mem_total_kb": mem_kb,
    "root_fs_type": fs_type,
}, indent=2))
PY
python3 /lab/verify.py
```

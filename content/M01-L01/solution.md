# M01-L01 İstinad Həll (Solution)

```bash
ln -sf /etc/hosts /workspace/link_to_hosts
SECRET=$(cat "$(find /lab -name '.vault_flag.txt' 2>/dev/null | head -n 1)")
INODE=$(stat -c '%i' /etc/hosts)
python3 - <<PY
import json, os
from pathlib import Path
Path("/workspace/nav_report.json").write_text(json.dumps({
    "hosts_inode": int("${INODE}"),
    "symlink_target": os.path.realpath("/workspace/link_to_hosts"),
    "hidden_secret": "${SECRET}".strip(),
}, indent=2))
PY
python3 /lab/verify.py
```

# M03-L03 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json, re
from pathlib import Path

events = json.loads(Path("/lab/fixtures/evtx_events.json").read_text())
logon = next(e for e in events if e["event_id"] == 4624)
proc = next(e for e in events if e["event_id"] == 4688)
flag = re.search(r"CYBERLAB-[A-Z0-9-]+", proc["command_line"]).group(0)

Path("/workspace/evtx_audit.json").write_text(json.dumps({
    "attacker_ip": logon["ip"],
    "compromised_user": logon["user"],
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

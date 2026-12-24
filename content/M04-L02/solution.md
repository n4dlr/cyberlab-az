# M04-L02 İstinad Həll (Solution)

```bash
python3 /lab/fixtures/mini_api.py &
SPID=$!
sleep 0.4
python3 - <<'PY'
import json, requests, socket
from pathlib import Path

with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
    s.settimeout(1.0)
    port_open = s.connect_ex(("127.0.0.1", 18081)) == 0

err_cnt = sum(1 for line in Path("/lab/fixtures/app.log").read_text().splitlines() if line.startswith("ERROR"))
flag = "".join(requests.get(f"http://127.0.0.1:18081/part/{i}", timeout=2).json()["chunk"] for i in (1, 2, 3))

Path("/workspace/py_report.json").write_text(json.dumps({
    "port_open": port_open,
    "error_count": err_cnt,
    "flag": flag,
}, indent=2))
PY
kill $SPID || true
python3 /lab/verify.py
```

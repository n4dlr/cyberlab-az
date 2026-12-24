# M02-L01 İstinad Həll (Solution)

```bash
tshark -r /lab/fixtures/layered_capture.pcap -T fields -e eth.src -e ip.dst -e udp.dstport -e data.data
python3 - <<'PY'
import json, subprocess
from pathlib import Path
out = subprocess.check_output(
    ["tshark", "-r", "/lab/fixtures/layered_capture.pcap", "-T", "fields", "-e", "eth.src", "-e", "ip.dst", "-e", "udp.dstport", "-e", "data.data"],
    text=True
).strip().split("\t")
Path("/workspace/osi_report.json").write_text(json.dumps({
    "src_mac": out[0],
    "dst_ip": out[1],
    "dst_port": int(out[2]),
    "payload_flag": bytes.fromhex(out[3]).decode("utf-8"),
}, indent=2))
PY
python3 /lab/verify.py
```

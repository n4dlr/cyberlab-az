# M02-L02 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import ipaddress, json
from pathlib import Path

net = ipaddress.ip_network("10.42.8.0/24")
subnets = [str(s) for s in net.subnets(new_prefix=26)]
target_net = ipaddress.ip_network("10.42.8.128/26")
hosts = json.loads(Path("/lab/fixtures/hosts_targets.json").read_text())
match = next(h for h in hosts if ipaddress.ip_address(h["ip"]) in target_net)

Path("/workspace/subnet_plan.json").write_text(json.dumps({
    "subnets": subnets,
    "usable_hosts_per_subnet": 62,
    "target_ip": match["ip"],
    "flag": match["flag"],
}, indent=2))
PY
python3 /lab/verify.py
```

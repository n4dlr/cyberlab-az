# M02-L08 İstinad Həll (Solution)

```bash
cat <<'NFT' > /workspace/hardened_firewall.nft
table inet filter {
  chain input {
    type filter hook input priority 0; policy drop;
    iif "lo" accept
    ct state established,related accept
    tcp dport 8443 accept
  }
}
NFT

FLAG=$(grep -Eo 'CYBERLAB-[A-Z0-9-]+' /lab/fixtures/broken_firewall.nft)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/fw_audit.json").write_text(json.dumps({"flag": "${FLAG}"}, indent=2))
PY
python3 /lab/verify.py
```

# M01-L02 İstinad Həll (Solution)

```bash
TOP_LINE=$(grep "AUTH_FAIL" /lab/fixtures/events.log | sed -E 's/.*src=([0-9.]+).*/\1/' | sort | uniq -c | sort -nr | head -n 1)
FAIL_COUNT=$(echo "$TOP_LINE" | awk '{print $1}')
TOP_IP=$(echo "$TOP_LINE" | awk '{print $2}')

grep -Eo 'SECRET_TOKEN=[A-Z0-9-]+' /lab/fixtures/events.log | cut -d= -f2 > /workspace/extracted_flag.txt
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/log_summary.json").write_text(json.dumps({
    "top_attacker_ip": "${TOP_IP}",
    "fail_count": int("${FAIL_COUNT}"),
}, indent=2))
PY
python3 /lab/verify.py
```

# M04-L07 İstinad Həll (Solution)

```bash
objdump -d -M intel /lab/fixtures/asm_gate | grep -A 20 "<check_pin>:"
# cmp edi/eax, 0x539 görünür -> 0x539 = 1337
FLAG=$(/lab/fixtures/asm_gate 1337)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/asm_report.json").write_text(json.dumps({
    "pin": 1337,
    "flag": "${FLAG}".strip(),
}, indent=2))
PY
python3 /lab/verify.py
```

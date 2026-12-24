# M00-L02 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import base64, json, struct
from pathlib import Path

Path("/workspace/conversions.json").write_text(json.dumps({
    "dec_213_bin": format(213, "08b"),
    "hex_cafe_int": int("0xCAFE", 16),
    "little_endian_hex": struct.pack("<I", 0x11223344).hex(),
}, indent=2))

# Çoxqatlı kodlaşdırmanın açılması (Base64 -> Hex -> UTF-8)
raw_b64 = base64.b64encode("CYBERLAB-ENCODING-OK-2026".encode("utf-8").hex().encode("ascii")).decode("ascii")
step1 = base64.b64decode(raw_b64).decode("ascii")
step2 = bytes.fromhex(step1).decode("utf-8")
Path("/workspace/decoded.txt").write_text(step2)
PY
python3 /lab/verify.py
```

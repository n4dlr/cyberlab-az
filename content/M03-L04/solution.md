# M03-L04 İstinad Həll (Solution)

```bash
cat <<'PS1' > /workspace/ps_audit.ps1
Get-Process | Select-Object Name, Id, Path
Get-Service | Where-Object { $_.Status -eq 'Running' }
Get-WinEvent -FilterHashtable @{LogName='Microsoft-Windows-PowerShell/Operational'; Id=4104} -MaxEvents 20
PS1

python3 - <<'PY'
import base64, json, re
from pathlib import Path
src = json.loads(Path("/lab/fixtures/ps_4104_obfuscated.json").read_text())
decoded = base64.b64decode(src["encoded_command"]).decode("utf-16-le")
flag = re.search(r"CYBERLAB-[A-Z0-9-]+", decoded).group(0)
Path("/workspace/ps_report.json").write_text(json.dumps({
    "decoded_command": decoded,
    "flag": flag,
}, indent=2))
PY
python3 /lab/verify.py
```

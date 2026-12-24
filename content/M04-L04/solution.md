# M04-L04 İstinad Həll (Solution)

```bash
cat <<'HTML' > /workspace/spa_demo.html
<!DOCTYPE html>
<html lang="az">
<head><meta charset="utf-8"><title>Safe SPA</title></head>
<body>
  <div id="status"></div>
  <script>
    const msg = "Sistem aktivdir";
    document.getElementById("status").textContent = msg;
  </script>
</body>
</html>
HTML

FLAG=$(node -e "const c = require('/lab/fixtures/frontend_bundle.js'); console.log(Buffer.from(c._devSecretB64, 'base64').toString('utf8'))")
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/js_report.json").write_text(json.dumps({"flag": "${FLAG}".strip()}, indent=2))
PY
python3 /lab/verify.py
```

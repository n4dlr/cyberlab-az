# M04-L03 İstinad Həll (Solution)

```bash
python3 - <<'PY'
import json, sqlite3
from pathlib import Path

conn = sqlite3.connect("/lab/fixtures/company.db")
cur = conn.cursor()
active_cnt = cur.execute("SELECT COUNT(*) FROM users WHERE active = ?", (1,)).fetchone()[0]
row = cur.execute("""
    SELECT u.username, s.flag
    FROM users u
    INNER JOIN departments d ON d.id = u.department_id
    INNER JOIN secrets s ON s.user_id = u.id
    WHERE d.name = ? AND u.active = ? AND u.is_lead = ?
""", ("BlueTeam", 1, 1)).fetchone()

Path("/workspace/sql_report.json").write_text(json.dumps({
    "active_users_count": active_cnt,
    "lead_username": row[0],
    "flag": row[1],
}, indent=2))
PY
python3 /lab/verify.py
```

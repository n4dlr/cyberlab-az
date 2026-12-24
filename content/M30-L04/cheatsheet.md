# M30-L04: Standartlar və hüquq — Cheat Sheet

| Əmr | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Dataset faylları |
| `jq -r '.[] | select(.status=="non_compliant") | .control' /lab/fixtures/controls.json` | Əsas sorğu |

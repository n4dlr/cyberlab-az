# M30-L01: Purple team — Cheat Sheet

| Əmr | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Dataset faylları |
| `jq -r '.[] | select(.detected==false) | .technique' /lab/fixtures/coverage.json` | Əsas sorğu |

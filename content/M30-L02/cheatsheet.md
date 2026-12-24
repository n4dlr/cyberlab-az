# M30-L02: Təhlükəsizlik arxitekturası — Cheat Sheet

| Əmr | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Dataset faylları |
| `jq -r '.[] | select(.spof==true) | .component' /lab/fixtures/arch.json` | Əsas sorğu |

# M30-L03: DevSecOps — Cheat Sheet

| Əmr | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Dataset faylları |
| `jq -r '.packages[] | select(.cve!="none") | .name' /lab/fixtures/sbom.json` | Əsas sorğu |

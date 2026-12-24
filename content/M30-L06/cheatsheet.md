# M30-L06: Karyera və sertifikat — Cheat Sheet

| Əmr | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Dataset faylları |
| `jq -r '.[] | select(.track=="blue" and .entry==true) | .cert' /lab/fixtures/certs.json` | Əsas sorğu |

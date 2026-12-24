# M22-L04: Windows privesc — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.unquoted==true) | .service' /lab/fixtures/win_services.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

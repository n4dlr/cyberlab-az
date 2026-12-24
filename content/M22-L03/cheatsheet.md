# M22-L03: Linux privesc — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.writable_by_user==true) | .path' /lab/fixtures/privesc_audit.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

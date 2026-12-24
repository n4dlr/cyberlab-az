# M21-L08: Injection və məntiq — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.risk=="high" and .type=="race_condition") | .endpoint' /lab/fixtures/logic.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

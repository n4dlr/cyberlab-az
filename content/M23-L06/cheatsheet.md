# M23-L06: Cloud hücum və müdafiə — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.action=="*" and .resource=="*") | .role' /lab/fixtures/iam_policies.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

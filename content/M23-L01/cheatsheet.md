# M23-L01: AD enumeration — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.edges[] | select(.rel=="GenericAll" and .dst=="DomainAdmins") | .src' /lab/fixtures/ad_graph.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

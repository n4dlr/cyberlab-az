# M23-L02: AD credential hücumları — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.enc=="RC4_0x17" and .gmsa==false) | .spn' /lab/fixtures/tgs_events.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

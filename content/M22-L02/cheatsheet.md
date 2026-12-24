# M22-L02: Parol təhlükəsizliyi — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `python3 -c "import hashlib; h=open('/lab/fixtures/target.sha256').read().strip(); print([w.strip() for w in open('/lab/fixtures/wordlist.txt') if hashlib.sha256(w.strip().encode()).hexdigest()==h][0])"` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

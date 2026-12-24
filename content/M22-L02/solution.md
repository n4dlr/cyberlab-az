# M22-L02: Parol təhlükəsizliyi — Rəsmi Həll İzahı

```bash
python3 -c "import hashlib; h=open('/lab/fixtures/target.sha256').read().strip(); print([w.strip() for w in open('/lab/fixtures/wordlist.txt') if hashlib.sha256(w.strip().encode()).hexdigest()==h][0])" > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `cyberlab2026`

# M21-L02: SQL injection — Rəsmi Həll İzahı

```bash
sqlite3 /lab/fixtures/app.db "SELECT secret FROM vaults WHERE tag='lab_sqli';" > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `vault_param_query`

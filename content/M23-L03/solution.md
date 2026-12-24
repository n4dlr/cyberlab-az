# M23-L03: Lateral movement və pivot — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.zone=="C") | .host' /lab/fixtures/topology.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `vault-core-01`

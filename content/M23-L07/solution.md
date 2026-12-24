# M23-L07: Sosial mühəndislik — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.indicator=="domain_mismatch") | .id' /lab/fixtures/se_cases.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `MSG-309`

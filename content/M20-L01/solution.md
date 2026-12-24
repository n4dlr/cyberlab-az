# M20-L01: Pentest metodologiyası — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.in_scope==false) | .target' /lab/fixtures/scope.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `prod-bank.external.invalid`

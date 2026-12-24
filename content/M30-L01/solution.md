# M30-L01: Purple team — Rəsmi Həll

```bash
jq -r '.[] | select(.detected==false) | .technique' /lab/fixtures/coverage.json > /lab/workspace/answer.txt
```

Gözlənilən: `T1053.005`

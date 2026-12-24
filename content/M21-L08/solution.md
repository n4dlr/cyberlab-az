# M21-L08: Injection və məntiq — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.risk=="high" and .type=="race_condition") | .endpoint' /lab/fixtures/logic.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `/api/redeem-coupon`

# M23-L04: C2 və persistence anlayışları — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.authorized==false) | .entry' /lab/fixtures/persistence.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `/etc/cron.d/sim_beacon`

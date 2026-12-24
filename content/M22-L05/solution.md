# M22-L05: Binar istismar — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.canary==false and .nx==false) | .binary' /lab/fixtures/checksec_sim.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `legacy_parser`

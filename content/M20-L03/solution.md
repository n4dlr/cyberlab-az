# M20-L03: Skan və enumeration — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.port>1024 and .service=="ssh") | .port' /lab/fixtures/nmap_sim.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `2222`

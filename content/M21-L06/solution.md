# M21-L06: Autentifikasiya zəiflikləri — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.single_use==false) | .flow' /lab/fixtures/auth_flows.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `legacy_reset_v1`

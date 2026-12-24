# M14-L02: Windows və AD hardening — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.unconstrained_delegation==true) | .account' /lab/fixtures/ad_audit.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `SRV-APP02$`

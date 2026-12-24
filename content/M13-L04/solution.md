# M13-L04: Threat intelligence — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.objects[] | select(.type=="attack-pattern") | .external_id' /lab/fixtures/stix_bundle.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `T1059.001`

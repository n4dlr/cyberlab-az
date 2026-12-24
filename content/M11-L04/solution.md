# M11-L04: EDR və XDR — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.persistence==true) | .name' /lab/fixtures/startup.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `updater_hidden`

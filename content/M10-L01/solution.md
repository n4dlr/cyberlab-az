# M10-L01: SOC iş axını — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.severity=="critical" and .verdict=="TP") | .id' /lab/fixtures/alerts.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `ALT-104`

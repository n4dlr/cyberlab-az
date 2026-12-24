# M11-L05: Deception — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.resource=="canary_db_creds") | .user' /lab/fixtures/canary_alerts.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `svc_contractor`

# M22-L04: Windows privesc — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.unquoted==true) | .service' /lab/fixtures/win_services.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `LabBackupSvc`

# M22-L03: Linux privesc — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.writable_by_user==true) | .path' /lab/fixtures/privesc_audit.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `/opt/jobs/backup.sh`

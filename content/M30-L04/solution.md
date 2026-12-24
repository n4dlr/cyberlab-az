# M30-L04: Standartlar və hüquq — Rəsmi Həll

```bash
jq -r '.[] | select(.status=="non_compliant") | .control' /lab/fixtures/controls.json > /lab/workspace/answer.txt
```

Gözlənilən: `MFA_ADMIN_REQUIRED`

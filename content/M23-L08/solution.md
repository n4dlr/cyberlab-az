# M23-L08: Pentest hesabatı — Rəsmi Həll İzahı

```bash
jq -r '.required_sections | join(",")' /lab/fixtures/report_rubric.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `executive_summary,finding,evidence,cvss,remediation,retest`

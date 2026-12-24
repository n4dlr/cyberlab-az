# M14-L03: Zəiflik idarəetməsi — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.kev==true) | .cve' /lab/fixtures/vulns.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `CVE-2026-1004`

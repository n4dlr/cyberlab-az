# M10-L04: Veb və şəbəkə logları — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
grep ' 200 ' /lab/fixtures/access.log | awk '$5>10000 {print $3}' | awk -F/ '{print $NF}' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `payroll_2026.csv`

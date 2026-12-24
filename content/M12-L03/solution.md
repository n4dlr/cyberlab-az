# M12-L03: Disk forensikası — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
strings /lab/fixtures/disk_slice.raw | grep -o 'RECOVERED:[A-Za-z0-9._-]*' | cut -d: -f2 > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `budget_q4.pdf`

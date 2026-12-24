# M10-L03: Windows telemetriyası — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.event_id==1 and .child=="powershell.exe") | .parent' /lab/fixtures/sysmon.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `winword.exe`

# M11-L02: YARA — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
yara /lab/fixtures/detect.yar /lab/fixtures/samples/ | awk -F/ '{print $NF}' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `target.bin`

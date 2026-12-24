# M10-L02: Linux logları — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
grep 'COMMAND=' /lab/fixtures/auth.log | head -n1 | sed 's/.*COMMAND=//' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `/usr/bin/cat /etc/shadow`

# M12-L01: IR prosesi — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
awk '/^3\./ {print $2}' /lab/fixtures/ir_steps.txt > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `containment`

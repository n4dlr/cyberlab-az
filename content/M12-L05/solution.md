# M12-L05: Phishing analizi — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
grep '^Return-Path:' /lab/fixtures/suspicious.eml | sed 's/.*<\(.*\)>.*/\1/' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `bounce@evil-lab.invalid`

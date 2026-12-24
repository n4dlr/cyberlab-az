# M13-L02: Dinamik analiz — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
awk '/DNS_QUERY/ {print $2}' /lab/fixtures/sandbox_trace.log > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `c2-beacon.lab.invalid`

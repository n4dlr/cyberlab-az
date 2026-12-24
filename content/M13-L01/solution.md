# M13-L01: Statik analiz — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
strings /lab/fixtures/benign_sim.bin | grep -o 'CFG_KEY=[A-Za-z0-9_]*' | cut -d= -f2 > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `alpha_telemetry_77`

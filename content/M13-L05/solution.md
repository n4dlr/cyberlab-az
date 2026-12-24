# M13-L05: Threat hunting — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.interval_std_sec < 2.0) | .host' /lab/fixtures/beacon_stats.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `wrk-088`

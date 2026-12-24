# M10-L06: Sorğu dili və dashboard — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r 'group_by(.host) | map({host:.[0].host, n:length}) | sort_by(.n) | last.host' /lab/fixtures/events.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `wrk-042`

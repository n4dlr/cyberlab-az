# M12-L06: Ransomware cavabı — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r 'sort_by(.ts) | .[0].host' /lab/fixtures/encrypt_events.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `srv-files-03`

# M21-L03: XSS — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.httponly==false) | .name' /lab/fixtures/cookies.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `lab_session_demo`

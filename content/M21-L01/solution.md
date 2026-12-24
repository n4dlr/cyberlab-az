# M21-L01: Burp və ZAP — Rəsmi Həll İzahı

```bash
grep '^X-Bypass-Header:' /lab/fixtures/http_req.txt | awk '{print $2}' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `beta-review-9`

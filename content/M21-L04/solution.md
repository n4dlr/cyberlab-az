# M21-L04: CSRF və SSRF — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.exposure=="internal_only" and .allowlist==false) | .url' /lab/fixtures/endpoints.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `http://127.0.0.1:9001/meta`

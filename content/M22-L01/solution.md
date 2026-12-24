# M22-L01: İstismar əsasları — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.cve=="CVE-2026-9001") | .service' /lab/fixtures/services.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `demo-echo-svc`

# M30-L06: Karyera və sertifikat — Rəsmi Həll

```bash
jq -r '.[] | select(.track=="blue" and .entry==true) | .cert' /lab/fixtures/certs.json > /lab/workspace/answer.txt
```

Gözlənilən: `BTL1`

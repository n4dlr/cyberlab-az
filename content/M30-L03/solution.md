# M30-L03: DevSecOps — Rəsmi Həll

```bash
jq -r '.packages[] | select(.cve!="none") | .name' /lab/fixtures/sbom.json > /lab/workspace/answer.txt
```

Gözlənilən: `demo-xml-legacy`

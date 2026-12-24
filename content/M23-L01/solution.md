# M23-L01: AD enumeration — Rəsmi Həll İzahı

```bash
jq -r '.edges[] | select(.rel=="GenericAll" and .dst=="DomainAdmins") | .src' /lab/fixtures/ad_graph.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `SVC_HELPDESK`

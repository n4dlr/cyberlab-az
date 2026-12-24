# M21-L07: Fayl və inclusion — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.outside_webroot==false) | .handler' /lab/fixtures/uploads.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `avatar_raw_save`

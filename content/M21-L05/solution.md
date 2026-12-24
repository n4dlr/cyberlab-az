# M21-L05: Access control — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.owner=="test_bob" and .checked_owner==false) | .id' /lab/fixtures/notes_api.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `note-204`

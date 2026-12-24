# M23-L06: Cloud hücum və müdafiə — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.action=="*" and .resource=="*") | .role' /lab/fixtures/iam_policies.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `dev-ci-overpriv-role`

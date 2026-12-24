# M10-L05: SIEM Wazuh — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r '.[] | select(.rule_level>=12) | .rule_id' /lab/fixtures/wazuh_alerts.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `100501`

# M11-L03: Suricata və Snort — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
jq -r 'select(.alert.signature_id==2001001) | .dns.rrname' /lab/fixtures/eve.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `exfil.invalid.lab`

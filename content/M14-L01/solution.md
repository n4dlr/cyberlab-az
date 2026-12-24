# M14-L01: Linux hardening — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
grep -E '^(PermitRootLogin|PasswordAuthentication) yes' /lab/fixtures/sshd_audit.conf | awk '{print $1}' | paste -sd, - > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `PermitRootLogin,PasswordAuthentication`

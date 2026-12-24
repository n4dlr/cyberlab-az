# M12-L02: Sübut toplama — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
(cd /lab/fixtures && sha256sum -c manifest.sha256 2>/dev/null) | awk -F: '/FAILED/ {print $1}' > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `evidence_b.bin`

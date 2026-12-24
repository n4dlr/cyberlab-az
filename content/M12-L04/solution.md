# M12-L04: Yaddaş forensikası — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
comm -13 <(sort /lab/fixtures/pslist.txt) <(sort /lab/fixtures/psscan.txt) > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `pid_4412_svch0st.exe`

# M13-L03: Reverse engineering — Rəsmi Həll İzahı

Aşağıdakı əmri lab terminalında icra edin:

```bash
python3 -c "h=[l.strip() for l in open('/lab/fixtures/crackme_xor.txt') if l.strip() and not l.startswith('#')][0]; print(''.join(chr(b^0x13) for b in bytes.fromhex(h)).lower())" > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `safe_key`

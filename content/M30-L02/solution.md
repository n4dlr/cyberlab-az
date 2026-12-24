# M30-L02: Təhlükəsizlik arxitekturası — Rəsmi Həll

```bash
jq -r '.[] | select(.spof==true) | .component' /lab/fixtures/arch.json > /lab/workspace/answer.txt
```

Gözlənilən: `shared_db_no_backup`

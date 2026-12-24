# M04-L03 Cheat Sheet — SQL

| Konstruksiya | İzah |
|---|---|
| `SELECT c1, c2 FROM t WHERE c1 = ?` | Parametrli təhlükəsiz sorğu |
| `INNER JOIN` / `LEFT JOIN` | Cədvəllərin birləşdirilməsi |
| `GROUP BY col HAVING COUNT(*) > 1` | Qruplar üzərində filtr |
| `CREATE INDEX idx_col ON t(col)` | Sürətli B-Tree axtarışı |
| `BEGIN; ... COMMIT;` / `ROLLBACK;` | ACID tranzaksiya bütövlüyü |
| **Least Privilege DB User** | Tətbiq üçün superuser QADAĞANDIR |

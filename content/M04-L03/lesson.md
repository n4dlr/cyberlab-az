---
code: M04-L03
slug: m04-l03-sql
title: "SQL"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M04-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**SQL (Structured Query Language)** relyasiyalı verilənlər bazalarının (PostgreSQL, SQLite, MySQL) standart sorğu dilidir. İstifadəçi məlumatlarını sorğulamaq (`SELECT`, `JOIN`), hesabat çıxarmaq (aqreqatlar), performansı qorumaq (indeks), məlumat bütövlüyü saxlamaq (tranzaksiya) və **SQL Injection**-dan qorunmaq (parametrli sorğular + ən az rol imtiyazları) üçün SQL-i dərindən bilməlisiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

- **JOIN:** İki fərqli cədvəli (məs. "İşçilər" və "Buraxılış kartları") ortaq ID sütunu üzrə birləşdirməkdir.
- **Parametrli sorğu (Prepared Statement):** Blankda adın yazılacağı xananı əvvəlcədən çərçivələməkdir — kimsə ad yerinə "Bütün arxivi sil!" yazsa belə, sistem onu komanda deyil, sadəcə mətn (data) kimi qəbul edir.

### Relasiyalı Cədvəl JOIN və Parametrli Sorğu Diaqramı

```text
[users (id, name)] <---(INNER JOIN users.id = badges.user_id)---> [badges (user_id, title)]
                                    |
   Zəif: "SELECT * FROM users WHERE name = '" + input + "'"       <-- SQL Injection!
   Etibarlı: cursor.execute("SELECT * FROM users WHERE name = ?", (input,))
```

<!-- section:subtopic-select -->
## 1. `SELECT` və `WHERE`

```sql
SELECT id, name, role FROM users WHERE role = 'student' ORDER BY id DESC LIMIT 10;
```
- `SELECT *` yerinə yalnız lazım olan sütunları yazın (həm sürətli, həm sızma riski az).

<!-- section:subtopic-join -->
## 2. `JOIN` (`INNER JOIN`, `LEFT JOIN`)

- **`INNER JOIN`:** Hər iki cədvəldə uyğun qeydi olan sətirləri qaytarır.
- **`LEFT JOIN`:** Sol cədvəlin bütün sətirlərini, sağ cədvəldə isə uyğun olanları (yoxdursa `NULL`) qaytarır.

```sql
SELECT u.username, k.secret_flag
FROM users u
INNER JOIN vaults k ON k.owner_id = u.id
WHERE u.department = 'SecOps';
```

<!-- section:subtopic-aggregates -->
## 3. Aqreqat Funksiyalar (`COUNT`, `SUM`, `AVG`, `GROUP BY`, `HAVING`)

```sql
SELECT category, COUNT(*) AS total FROM challenges GROUP BY category HAVING COUNT(*) >= 2;
```
- `WHERE` qruplaşmadan əvvəl sətirləri, `HAVING` isə `GROUP BY`-dan sonra qrupları filtrləyir.

<!-- section:subtopic-index -->
## 4. İndeks (`CREATE INDEX`)

İndekslər `B-Tree` strukturu ilə milyonlarla sətirdə `WHERE` axtarışını `O(N)`-dən `O(log N)`-ə endirir (əks halda tam cədvəl skanı — Full Table Scan baş verir).

<!-- section:subtopic-transaction -->
## 5. Tranzaksiya (`BEGIN`, `COMMIT`, `ROLLBACK`)

**ACID** zəmanəti: bir neçə əməliyyat (məs. balans köçürməsi) ya **tamamilə birlikdə uğurlu olur (`COMMIT`)**, ya da xəta anında **geri qaytarılır (`ROLLBACK`)** — Race Condition və yarımçıq qeydlərin qarşısını alır.

<!-- section:subtopic-prepared -->
## 6. Parametrli Sorğu (Prepared Statements)

Məlumatı (`data`) SQL kodundan (`syntax`) tam ayırır. Python `sqlite3`/`psycopg`, PHP PDO/Eloquent hamısı `?` və ya `:param` bind parametrlərini dəstəkləyir.

```python
import sqlite3
conn = sqlite3.connect("/lab/fixtures/company.db")
cur = conn.cursor()
cur.execute("SELECT username FROM users WHERE role = ?", ("analyst",))
```

<!-- section:subtopic-roles -->
## 7. DB Rolları və Ən Az İmtiyaz (Least Privilege)

Veb tətbiq heç vaxt `postgres` (superuser) rolu ilə qoşulmamalıdır! Tətbiq üçün yalnız lazım olan cədvəllərdə `SELECT, INSERT, UPDATE` hüququ olan ayrıca DB istifadəçisi yaradılır (`REVOKE ALL` / `GRANT`).

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`GROUP BY` xətası (`must appear in GROUP BY clause`):** PostgreSQL-də `SELECT`-də olan bütün aqreqatsız sütunlar `GROUP BY`-da olmalıdır.
2. **N+1 sorğu problemi:** Dövr içində sorğu göndərmək yerinə `JOIN` və ya `IN (...)` işlədin.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** String birləşdirmə üzərində **SQL Injection** (`' OR 1=1--`, `UNION SELECT`), DB superuser icazəsi ilə `COPY ... FROM PROGRAM` (PostgreSQL RCE!).
- **Aşkarlama (Blue Team):** DB/WAF loglarında sintaksis xətaları (`SQLSTATE 42601`), uzun `UNION`/`SLEEP` sorğuları, qeyri-adi sayda sətir oxuyan (`SELECT *`) sorğular.
- **Müdafiə (Hardening):** 100% **parametrli sorğular (Prepared Statements)**, tətbiq üçün non-superuser DB rolu, `pg_hba.conf`-da yalnız TLS + `scram-sha-256` autentifikasiya.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/company.db` SQLite/PostgreSQL uyğun bazasını parametrli sorğularla (`?`) sorğulayaraq departament üzrə istifadəçi sayını hesablayın.
- **CTF:** `users`, `departments` və `secrets` cədvəllərini düzgün `INNER JOIN` ilə birləşdirib yalnız `active = 1` olan `BlueTeam` rəhbərinin flagını çıxarın və `/workspace/sql_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `SELECT/JOIN/GROUP BY`, indekslər, ACID tranzaksiyalar, parametrli sorğular və ən az DB rol imtiyazları təhlükəsiz verilənlər bazası işinin əsasıdır.
- **Rəsmi mənbələr:** PostgreSQL Official Documentation (`postgresql.org/docs`), OWASP SQL Injection Prevention Cheat Sheet.
- **Yoxlanma tarixi:** `2026-12-24`

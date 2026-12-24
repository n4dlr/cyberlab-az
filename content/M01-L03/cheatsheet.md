# M01-L03 Cheat Sheet — İstifadəçilər və icazələr

| Əmr | Parametrlər | İzah |
|---|---|---|
| `id` | `-u` UID, `-g` GID | Cari istifadəçi kimliyi |
| `chmod 0600 fayl` | `r=4, w=2, x=1` | Sahibə `rw`, digərlərinə `---` |
| `chmod 4755 / 2770 / 1777` | `4` SUID, `2` SGID, `1` Sticky | Xüsusi icazə bitləri |
| `umask 0027` | çıxılan bit maskası | Yeni fayl `640`, qovluq `750` |
| `setfacl -m u:ad:rw fayl` | `-m` dəyiş, `-x` sil | Konkret istifadəçiyə ACL |
| `getfacl -p fayl` | `-p` tam yol | ACL siyahısını oxumaq |
| `find / -perm -4000 2>/dev/null` | `-perm -4000` | Bütün SUID binarları tapmaq |

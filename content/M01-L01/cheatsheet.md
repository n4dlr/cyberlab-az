# M01-L01 Cheat Sheet — Fayl sistemi və naviqasiya

| Əmr | Parametrlər | İzah |
|---|---|---|
| `ls -laht` | `-l` uzun, `-a` gizli, `-h` ölçü, `-t` vaxt | Qovluq tərkibi |
| `find / -type f -name "*.conf" 2>/dev/null` | `-type f` fayl, `-name` şablon | Dərin axtarış |
| `stat -c '%i %h %n' fayl` | `%i` inode, `%h` link sayı | Inode yoxlaması |
| `ln -s hədəf link` | `-s` simvolik link | Symlink yaratmaq |
| `readlink -f link` | `-f` kanonik yol | Həqiqi hədəfi açmaq |
| `findmnt -o TARGET,FSTYPE,OPTIONS /tmp` | `-o` sütunlar | Mount bayraqları (`noexec,nosuid`) |

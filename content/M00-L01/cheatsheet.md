# M00-L01 Cheat Sheet — Kompüter necə işləyir

| Komanda | Parametrlər | Məqsəd |
|---|---|---|
| `lscpu -e=CPU,CORE,SOCKET` | `-e`: cədvəl formatı | CPU və nüvə xəritəsi |
| `free -h -w` | `-h`: insan oxuyacağı, `-w`: geniş | RAM və Swap istifadəsi |
| `df -hT /yol` | `-h`: ölçü, `-T`: fayl sistemi tipi | Disk doluluğu və FS tipi |
| `df -i` | `-i`: inode | Inode tükənməsi yoxlaması |
| `ps -eo pid,ppid,comm,%mem` | `-e`: hamısı, `-o`: sütunlar | Proses ağacı və yaddaş |
| `grep MemTotal /proc/meminfo` | `/proc/meminfo`: kernel interfeysi | Dəqiq RAM KB dəyəri |

## Təhlükəsizlik Yaddaşı
- **Hücum:** RAM dump, gizli PPID prosesləri, resurs tükənməsi (fork bomb).
- **Müdafiə:** `mem_limit`, `pids_limit`, `kernel.yama.ptrace_scope`, disk şifrələməsi.

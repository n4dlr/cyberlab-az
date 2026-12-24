# M03-L01 Cheat Sheet — Windows arxitekturası

| Anlayış / Komanda | İzah |
|---|---|
| `User Mode (Ring 3)` vs `Kernel Mode (Ring 0)` | Tətbiqlər (`ntdll.dll`) vs `ntoskrnl.exe` |
| `S-1-5-18` / `S-1-5-32-544` | `SYSTEM` / `BUILTIN\Administrators` |
| `icacls <fayl> /inheritance:r` | Miras icazələri sil (`Deny > Allow`) |
| `dir /r` / `Get-Item -Stream *` | NTFS ADS axınlarını görmək |
| `whoami /priv` / `whoami /groups` | Integrity Level (Medium/High/System) və tokenlər |

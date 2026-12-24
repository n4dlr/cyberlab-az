# M03-L02 Cheat Sheet — Registry, servislər, proseslər

| Alət / Yol | Məqsəd |
|---|---|
| `HKLM` vs `HKCU` | Sistem səviyyəli vs Cari istifadəçi Registry |
| `reg query "...\CurrentVersion\Run"` | Avtomatik açılış açarları |
| `sc queryex` / `sc qc <servis>` | Servis statusu və binary yolu |
| `schtasks /query /fo LIST /v` | Planlı tapşırıqlar |
| **Sysinternals Autoruns** | Bütün persistence nöqtələri + imza yoxlaması |
| **Process Explorer** | Valideyn-övlad proses ağacı (`svchost` <- `services.exe`) |

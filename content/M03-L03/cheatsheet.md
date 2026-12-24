# M03-L03 Cheat Sheet — Event Log

| Event ID | Jurnal | Məna |
|---|---|---|
| `4624` | Security | Uğurlu giriş (`LogonType`: 2 Lokal, 3 Şəbəkə, 10 RDP) |
| `4625` | Security | Uğursuz giriş (Brute-force / Spraying) |
| `4688` | Security | Yeni proses yaradıldı (+ `CommandLine`) |
| `4720` | Security | Yeni istifadəçi hesabı yaradıldı |
| `7045` | System | Yeni servis quraşdırıldı (`ImagePath`) |
| `1102` | Security | Audit logları təmizləndi! |
| `auditpol /get /category:*` | CLI | Aktiv audit siyasətini yoxlamaq |

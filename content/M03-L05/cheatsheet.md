# M03-L05 Cheat Sheet — Active Directory

| Komponent | Port / Məqsəd |
|---|---|
| **Forest** | Əsas təhlükəsizlik sərhədi |
| **Domain & OU** | Obyekt iyerarxiyası + **GPO** (`SYSVOL`) |
| **Kerberos** | TCP/UDP `88`, TGT + TGS biletləri (NTP saat fərqi < 5 dəq) |
| **NTLM** | Challenge-response (Relay / PtH riski — məhdudlaşdır!) |
| **LDAP / LDAPS** | TCP `389` / `636` (Signing + Channel Binding) |
| **Samba AD DC** | `samba-tool domain provision` |

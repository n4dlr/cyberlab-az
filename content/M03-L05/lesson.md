---
code: M03-L05
slug: m03-l05-active-directory
title: "Active Directory"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M03
module_slug: windows-fundamentals
module_title: "Windows"
module_position: 4
phase: 2
difficulty: 2
est_minutes: 60
version: 1
status: published
prerequisites:
  - M03-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Active Directory (AD)** korporativ şəbəkələrdə istifadəçiləri, kompüterləri, qrupları və təhlükəsizlik siyasətlərini mərkəzləşdirilmiş şəkildə idarə edən kimlik və kataloq xidmətidir. Müasir korporativ pentestlərin böyük əksəriyyəti AD üzərində aparılır. **Forest, Domain, OU, GPO, Kerberos, NTLM, LDAP və Trust** anlayışlarını bilmədən nə Samba AD DC qurmaq, nə də Kerberos/LDAP hücumlarını anlamaq olar.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Forest:** Bir holdinqin bütün şirkətlər qrupudur (təhlükəsizlik sərhədi Forest-dir, Domain deyil!).
- **Domain:** Holdinq daxilindəki konkret bir şirkət (`corp.local`).
- **OU (Organizational Unit):** Şirkətin daxilindəki şöbələr (`IT`, `Finance`) — buraya **GPO** (qaydalar toplusu) tətbiq olunur.
- **Kerberos:** Mərkəzi kassadan (KDC) möhürlü konsert bileti (**TGT -> TGS**) alıb qapıda göstərməkdir (parol hər qapıda göndərilmir!).

### Active Directory və Kerberos Diaqramı

```text
[Forest: corp.local]
   ├── [Domain: corp.local] <===(Trust)===> [Domain: partner.local]
   │      ├── OU=Admins  <-- GPO (Hardening)
   │      └── OU=Workstations
   └── [Domain Controller (KDC + LDAP:389/636)]
          1. AS-REQ/REP -> TGT  --->  2. TGS-REQ/REP -> Service Ticket (TGS)
```

<!-- section:subtopic-forest -->
## 1. Forest (Meşə)

**Forest** AD-nin ən yüksək məntiqi konteyneridir və əsas **təhlükəsizlik sərhədidir (Security Boundary)**. Eyni Forest içindəki bütün Domain-lər vahid Schema və Global Catalog-u paylaşır (Enterprise Admins bütün Forest-ə hakimdir).

<!-- section:subtopic-domain -->
## 2. Domain və Domain Controller (DC)

**Domain** ortaq istifadəçi bazasını və siyasəti paylaşan obyektlər qrupudur (`cyberlab.local`). **DC (Domain Controller)** AD bazasını (`NTDS.dit`), **KDC (Kerberos)** və **LDAP**-ı saxlayan əsas serverdir (Linux alternativi: **Samba AD DC**).

<!-- section:subtopic-ou -->
## 3. OU (Organizational Unit)

**OU** istifadəçiləri və kompüterləri məntiqi qruplara ayıraraq üzərinə **GPO** bağlamaq və inzibati səlahiyyətləri delegasiya etmək üçün istifadə olunan konteynerdir.

<!-- section:subtopic-gpo -->
## 4. GPO (Group Policy Object)

**GPO** Domain və ya OU səviyyəsində bütün Windows maşınlarına mərkəzi qaydalar (parol uzunluğu, firewall, Audit Policy, AppLocker) tətbiq edir. SYSVOL (`\\dc\SYSVOL`) paylaşımında saxlanır.

<!-- section:subtopic-kerberos -->
## 5. Kerberos (Port `88`)

AD-də əsas autentifikasiya protokoludur:
1. İstifadəçi parolunun hash-i ilə KDC-dən **TGT (Ticket Granting Ticket)** alır (`AS-REQ/AS-REP`).
2. Hər hansı servisə (SMB, HTTP, MSSQL — **SPN** ilə tanınır) girmək üçün TGT təqdim edib **TGS (Service Ticket)** alır (`TGS-REQ/TGS-REP`).

<!-- section:subtopic-ntlm -->
## 6. NTLM (Challenge-Response)

Köhnə autentifikasiya protokoludur (`LM -> NTLMv1 -> NTLMv2`). Ticket istifadə etmir; **Pass-the-Hash** və **NTLM Relay** hücumlarına açıq olduğu üçün müasir AD-də məhdudlaşdırılır.

<!-- section:subtopic-ldap -->
## 7. LDAP / LDAPS (Port `389` / `636`)

**LDAP (Lightweight Directory Access Protocol)** AD kataloqundakı istifadəçi, qrup, SPN və atributları sorğulamaq üçün istifadə olunur (`ldapsearch`). Şifrəsiz `389` əvəzinə **LDAPS (`636` TLS)** və **LDAP Signing** məcburidir.

```bash
python3 /lab/fixtures/ldap_sim.py --filter "(objectClass=user)"
```
- `ldapsearch -x -H ldap://dc.corp.local -b "DC=corp,DC=local" "(objectClass=user)"`: Anonim/sadə bind ilə domen istifadəçilərini sorğulayır.

<!-- section:subtopic-trust -->
## 8. Domain Trust (Etibar Əlaqələri)

İki fərqli Domain və ya Forest arasında istifadəçilərin digər domendəki resurslara çıxışını təmin edən körpüdür (**Parent-Child**, **Cross-Forest**, **One-Way / Two-Way**). **SID Filtering** olmadan qurulan trust əlaqələri bir domendən digərinə sıçramağa imkan verir.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Kerberos `KRB_AP_ERR_SKEW` xətası:** Klientlə Domain Controller arasında saat fərqi **5 dəqiqədən** çoxdur (Kerberos saat sinxronizasiyasına — NTP-yə həssasdır!).
2. **AD DNS işləmir:** AD tamamilə DNS (SRV qeydləri: `_ldap._tcp`, `_kerberos._tcp`) üzərində işləyir; klientin DNS-i mütləq DC olmalıdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** İstənilən domen istifadəçisinin LDAP-ı oxuyub **BloodHound** qrafı çıxarması, **Kerberoasting** (`SPN`-li hesabların TGS-ini sındırmaq), **AS-REP Roasting**, **NTLM Relay**, zəif GPO və ya SYSVOL `cpassword` axtarışı.
- **Aşkarlama (Blue Team):** Event ID `4769` (RC4 şifrəli TGS sorğuları), `4768` (pre-auth olmayan TGT), yüksək həcmli LDAP sorğuları, `SYSVOL` və `GPO` dəyişiklikləri.
- **Müdafiə (Hardening):** AD **Tiering modeli** (Domain Admin-lərin adi iş stansiyalarına girməməsi), uzun/gMSA servis parolları, **AES-256 Kerberos**, **LDAP Signing + Channel Binding**, **SMB Signing**, NTLM-in məhdudlaşdırılması.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** Samba AD DC / LDAP kataloq strukturunu (`/lab/fixtures/ad_directory.ldif` və `/lab/fixtures/ldap_sim.py`) sorğulayaraq Domain, OU, İstifadəçi və SPN qeydlərini çıxarın.
- **CTF:** LDAP sorğusu ilə `servicePrincipalName` və gizli `description` / `info` atributunda saxlanılan flagı tapıb `/workspace/ad_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Forest AD-də təhlükəsizlik sərhədidir; OU-lara GPO tətbiq olunur; Kerberos (`88`) TGT/TGS, LDAP (`389/636`) kataloq sorğusu üçündür.
- **Rəsmi mənbələr:** Microsoft Active Directory Architecture, Samba AD DC Wiki (`wiki.samba.org`), RFC 4120 (Kerberos V5), RFC 4511 (LDAPv3).
- **Yoxlanma tarixi:** `2026-12-24`

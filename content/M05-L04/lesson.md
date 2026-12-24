---
code: M05-L04
slug: m05-l04-hucum-modelleri
title: "Hücum modelləri"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M05
module_slug: security-foundations
module_title: "Təhlükəsizlik əsasları"
module_position: 6
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M05-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kiberhücumlar təsadüfi addımlar deyil, müəyyən mərhələlər və davranış nümunələri üzrə baş verir. **Cyber Kill Chain**, **MITRE ATT&CK**, **Diamond Model**, **TTP**, **IOC** və **STRIDE** modelləri həm SOC/Blue Team analitiklərinin hadisəni mərhələ-mərhələ anlaması, həm də mühəndislərin sistem dizayn edərkən **Threat Modeling** aparması üçün ortaq çərçivələrdir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Kill Chain:** Soyğunun xronologiyasıdır (Binanı müşahidə -> Alət hazırlama -> İçəri girmə -> Seyfi açma -> Qaçma); bir mərhələni qırsanız soyğun dayanır.
- **MITRE ATT&CK:** Soyğunçuların konkret fəndlərinin (`T1059` PowerShell, `T1003` Credential Dumping) ensiklopediyasıdır.
- **STRIDE:** Binanı tikməzdən əvvəl "Kim qapını saxtalaşdıra bilər (S)? Kim sənədi dəyişə bilər (T)?" suallarını verən memar yoxlamasıdır.

### Hücum Modelləri Müqayisə Diaqramı

```text
[Lockheed Martin Kill Chain] -> Recon -> Weaponize -> Deliver -> Exploit -> Install -> C2 -> Actions
[MITRE ATT&CK]               -> Taktika (Nə?) -> Texnika (Necə? T1059.001) -> Prosedur
[Diamond Model]              -> Adversary <-> Capability <-> Infrastructure <-> Victim
[STRIDE (Design)]            -> Spoofing | Tampering | Repudiation | Info Disclosure | DoS | EoP
```

<!-- section:subtopic-killchain -->
## 1. Cyber Kill Chain (7 Mərhələ)

1. **Reconnaissance** (Kəşfiyyat) -> 2. **Weaponization** -> 3. **Delivery** (Phishing/USB) -> 4. **Exploitation** -> 5. **Installation** (Persistence) -> 6. **Command & Control (C2)** -> 7. **Actions on Objectives** (Sızma/Ransomware).

<!-- section:subtopic-mitre -->
## 2. MITRE ATT&CK

Real hücum müşahidələrinə əsaslanan **Taktika** (hücumçunun məqsədi: *Initial Access*, *Execution*, *Persistence*, *Privilege Escalation*, *Credential Access*, *Lateral Movement*, *Exfiltration*) və **Texnika** (`T1566` Phishing, `T1059` Command & Scripting, `T1558.003` Kerberoasting) matrisidir.

<!-- section:subtopic-diamond -->
## 3. Diamond Model (Almaz Modeli)

İnsident analizində 4 təpə nöqtəsini bağlayır: **Adversary** (Kim), **Capability** (Hansı alət/exploit), **Infrastructure** (Hansı IP/domen), **Victim** (Kim hədəf alınıb).

<!-- section:subtopic-ttp-ioc -->
## 4. TTP vs IOC

- **IOC (Indicator of Compromise):** Statik artefaktlar — IP ünvanı, domen, fayl MD5/SHA256 hash-i (hücumçu tərəfindən saniyədə dəyişdirilə bilər).
- **TTP (Tactics, Techniques, Procedures):** Hücumçunun davranış tərzi (`powershell -enc`, `vssadmin delete shadows`) — dəyişdirilməsi ən çətin olan və ən yüksək dəyərli aşkarlama hədəfidir (**Pyramid of Pain**).

<!-- section:subtopic-stride -->
## 5. STRIDE (Threat Modeling)

- **S**poofing (Saxtalaşdırma) -> Autentifikasiya
- **T**ampering (Dəyişdirmə) -> Bütövlük (HMAC/İmza)
- **R**epudiation (İnkar etmə) -> Audit Logları
- **I**nformation Disclosure (Məlumat Sızması) -> Şifrələmə / RBAC
- **D**enial of Service (İmtina) -> Rate Limit / Kvota
- **E**levation of Privilege (İmtiyaz Yüksəltmə) -> Least Privilege / Sandbox

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Yalnız IP/Hash bloklamaqla kifayətlənmək:** Hücumçu yeni IP və recompile edilmiş fayl işlədəndə bütün müdafiə kor olur — aşkarlama **TTP** əsaslı yazılmalıdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Zəncirin bütün halqalarını planlaşdırmaq (məs. Phishing -> Macro/PowerShell -> LSASS Dump -> Lateral Movement -> Exfil).
- **Aşkarlama (Blue Team):** Alertləri **MITRE ATT&CK** ID-lərinə bağlayaraq (`T1059.001`, `T1053.005`) aşkarlama boşluqlarını (coverage gaps) görmək.
- **Müdafiə (Hardening):** Sistem dizaynında **STRIDE** Threat Model aparmaq və Kill Chain-in mümkün qədər erkən mərhələsində (Delivery/Execution) qarşısını almaq.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/threat_model.json` faylında verilmiş veb API sistemi üçün **STRIDE** təhlükə modeli hazırlayın.
- **CTF:** `/lab/fixtures/incident_trace.json` hadisə ssenarisini **MITRE ATT&CK** texnikalarına (`T1566`, `T1059.001`, `T1053.005`) uyğunlaşdırıb `/workspace/attack_map.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Kill Chain xətti zənciri, ATT&CK TTP davranışlarını, Diamond Model insident əlaqələrini, STRIDE isə dizayn təhlükələrini modelləşdirir.
- **Rəsmi mənbələr:** MITRE ATT&CK (`attack.mitre.org`), Lockheed Martin Cyber Kill Chain, Microsoft STRIDE Threat Modeling.
- **Yoxlanma tarixi:** `2026-12-24`

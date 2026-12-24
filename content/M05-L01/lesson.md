---
code: M05-L01
slug: m05-l01-risk-ve-idareetme
title: "Risk və idarəetmə"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M05
module_slug: security-foundations
module_title: "Təhlükəsizlik əsasları"
module_position: 6
phase: 2
difficulty: 2
est_minutes: 50
version: 1
status: published
prerequisites:
  - M04-L07
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Kibertəhlükəsizlik yalnız alət işlətmək deyil — **hansı aktivi nədən və nə qədər xərclə qorumaq lazım olduğunu** düzgün qiymətləndirməkdir. **CIA üçlüyü**, **Aktiv (Asset)**, **Təhdid (Threat)**, **Zəiflik (Vulnerability)**, **Risk Matrisi** və **Kontrol növləri** bütün təhlükəsizlik qərarlarının əsasını təşkil edir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Aktiv:** Evinizdəki qızıl zinət əşyaları.
- **Zəiflik:** Pəncərənin qıfılının xarab olması.
- **Təhdid:** Küçədəki oğrular.
- **Risk:** Oğrunun xarab pəncərədən girib qızılları aparma ehtimalı və dəymiş zərər (**Risk = Ehtimal × Təsir**).
- **Kontrollar:** Qıfılı düzəltmək (Preventive), kamera qoymaq (Detective), ehtiyat nüsxə/sığorta (Corrective).

### Risk Formulu və Kontrol Növləri Diaqramı

```text
[Aktiv] + [Zəiflik] + [Təhdid] ---> [Risk = Ehtimal (Likelihood) x Təsir (Impact)]
                                            |
        +-----------------------------------+-----------------------------------+
        v                                   v                                   v
[Preventive (Qabaqlayıcı)]      [Detective (Aşkarlayıcı)]        [Corrective (Bərpaedici)]
  Firewall, MFA, Encryption       SIEM, IDS, Audit Logs            Backup Restore, IR Playbook
```

<!-- section:subtopic-cia -->
## 1. CIA Üçlüyü (Confidentiality, Integrity, Availability)

- **Məxfilik (Confidentiality):** Məlumat yalnız icazəli şəxslərə açıqdır (Şifrələmə, RBAC).
- **Bütövlük (Integrity):** Məlumat icazəsiz dəyişdirilməyib (Hash, HMAC, Rəqəmsal imza).
- **Əlçatanlıq (Availability):** Sistem lazım olanda işləyir (Redundancy, DDoS müdafiəsi, Backup).

<!-- section:subtopic-asset -->
## 2. Aktiv (Asset)

Şirkət üçün dəyəri olan hər şey: müştəri bazası, mənbə kodu, domain controller, əməkdaşlar, reputasiya.

<!-- section:subtopic-threat -->
## 3. Təhdid (Threat)

Aktivə zərər verə biləcək xarici və ya daxili amil (ransomware qrupu, insider, təbii fəlakət).

<!-- section:subtopic-vulnerability -->
## 4. Zəiflik (Vulnerability)

Təhdidin istifadə edə biləcəyi boşluq (yamaqsız server, zəif parol, yanlış firewall qaydası).

<!-- section:subtopic-matrix -->
## 5. Risk Matrisi (`Risk = Likelihood × Impact`)

1–5 şkalası ilə qiymətləndirilir (məs. Ehtimal 5 × Təsir 5 = **25 Kritik Risk**). Riskə 4 cavab var: **Mitigate (Azalt)**, **Transfer (Sığortala/Autsors et)**, **Avoid (Fəaliyyəti dayandır)**, **Accept (Rəsmi qəbul et)**.

<!-- section:subtopic-controls -->
## 6. Kontrol Növləri

- **Preventive (Qabaqlayıcı):** MFA, `nftables` deny-by-default, SAST.
- **Detective (Aşkarlayıcı):** SIEM alertləri, Sysmon, IDS.
- **Corrective (Bərpaedici):** Backup-dan bərpa, patch tətbiqi.
- **Deterrent / Compensating:** Hüquqi xəbərdarlıq banneri, köhnə sistem qarşısında WAF.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **Hər zəifliyə eyni prioritet vermək:** İnternetə açıq olmayan test serverindəki aşağı təsirli bug üçün əsas ödəniş API-dəki kritik RCE-ni gözlətmək olmaz — **Risk Matrisi** işlədilməlidir.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Zəncirvari hücumlarla (məs. açıq test portalı -> daxili AD) riski artıraraq yüksək təsirli aktivlərə çatmaq.
- **Aşkarlama (Blue Team):** Kritik aktivlərin inventarını (Asset Inventory) və konfiqurasiya dəyişikliklərini izləmək.
- **Müdafiə (Hardening):** Aktiv təsnifatı, risk reyestri (Risk Register), dərin müdafiə (Preventive + Detective + Corrective).

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/risk_scenarios.json` ssenarilərindən mini risk reyestri (`/workspace/risk_register.json`) hazırlayın.
- **CTF:** Verilmiş 4 ssenari içindən ən yüksək `likelihood * impact` xalına malik kritik riski seçib `critical_id` və `flag` dəyərini qeyd edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- CIA (Məxfilik, Bütövlük, Əlçatanlıq), Risk = Ehtimal × Təsir, Kontrollar (Preventive, Detective, Corrective).
- **Rəsmi mənbələr:** NIST SP 800-30 (Risk Assessment), ISO/IEC 27005.
- **Yoxlanma tarixi:** `2026-12-24`

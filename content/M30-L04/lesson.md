---
code: M30-L04
slug: m30-l04-standartlar-ve-huquq
title: "Standartlar və hüquq"
track_slug: purple-capstone-career
track_title: "Purple Team, Arxitektura və Karyera"
track_position: 4
module_code: M30
module_slug: purple-team-career
module_title: "Purple team və karyera"
module_position: 16
phase: 5
difficulty: 5
est_minutes: 60
version: 1
status: published
prerequisites:
  - M30-L03
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Standartlar və hüquq** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Govern -> Identify -> Protect -> Detect -> Respond -> Recover (NIST CSF 2.0)
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### ISO 27001

**ISO 27001** — `Standartlar və hüquq` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `ISO 27001` elementini yoxlayın.

### NIST CSF 2.0

**NIST CSF 2.0** — `Standartlar və hüquq` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `NIST CSF 2.0` elementini yoxlayın.

### PCI DSS

**PCI DSS** — `Standartlar və hüquq` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `PCI DSS` elementini yoxlayın.

### məxfilik

**məxfilik** — `Standartlar və hüquq` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `məxfilik` elementini yoxlayın.

### AR kibercinayət qanunvericiliyi

**AR kibercinayət qanunvericiliyi** — `Standartlar və hüquq` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `AR kibercinayət qanunvericiliyi` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.status=="non_compliant") | .control' /lab/fixtures/controls.json
```

**Nümunə çıxış:**
```text
MFA_ADMIN_REQUIRED
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Kontrol xəritəsi
- **CTF:** Ssenaridə pozulan kontrol
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- NIST CSF 2.0
- ISO/IEC 27001:2022
- PCI DSS v4.0

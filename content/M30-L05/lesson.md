---
code: M30-L05
slug: m30-l05-yekun-capstone
title: "Yekun capstone"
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
  - M30-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Yekun capstone** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Discover -> Validate Risk -> Detect -> Respond -> Harden -> Report -> Present
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### kəşf

**kəşf** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `kəşf` elementini yoxlayın.

### istismar

**istismar** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `istismar` elementini yoxlayın.

### aşkarlama

**aşkarlama** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `aşkarlama` elementini yoxlayın.

### IR

**IR** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `IR` elementini yoxlayın.

### hardening

**hardening** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `hardening` elementini yoxlayın.

### hesabat

**hesabat** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `hesabat` elementini yoxlayın.

### müdafiə olunan təqdimat

**müdafiə olunan təqdimat** — `Yekun capstone` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `müdafiə olunan təqdimat` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.final_token' /lab/fixtures/capstone_summary.json
```

**Nümunə çıxış:**
```text
CYBERLAB-CAPSTONE-2026-AZ
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Uydurma şirkət mühiti
- **CTF:** Çoxmərhələli final CTF
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- MITRE ATT&CK
- NIST SP 800-61r2
- PTES

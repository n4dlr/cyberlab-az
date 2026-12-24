---
code: M30-L06
slug: m30-l06-karyera-ve-sertifikat
title: "Karyera və sertifikat"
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
  - M30-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Karyera və sertifikat** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Foundations (Security+) -> Blue (BTL1/CySA+) | Red (eJPT/PNPT/OSCP) -> Portfolio + Labs
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### Security+

**Security+** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `Security+` elementini yoxlayın.

### BTL1

**BTL1** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `BTL1` elementini yoxlayın.

### CySA+

**CySA+** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `CySA+` elementini yoxlayın.

### eJPT

**eJPT** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `eJPT` elementini yoxlayın.

### PNPT

**PNPT** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `PNPT` elementini yoxlayın.

### OSCP

**OSCP** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `OSCP` elementini yoxlayın.

### portfolio

**portfolio** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `portfolio` elementini yoxlayın.

### müsahibə

**müsahibə** — `Karyera və sertifikat` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `müsahibə` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.track=="blue" and .entry==true) | .cert' /lab/fixtures/certs.json
```

**Nümunə çıxış:**
```text
BTL1
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Portfolio səhifəsi
- **CTF:** Sınaq müsahibəsi testi
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- CompTIA Security+
- SBT BTL1
- OffSec OSCP

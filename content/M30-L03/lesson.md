---
code: M30-L03
slug: m30-l03-devsecops
title: "DevSecOps"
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
  - M30-L02
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**DevSecOps** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Commit -> SAST + Secret Scan -> SCA/SBOM -> Build & Sign Image -> DAST -> Deploy
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### SAST

**SAST** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `SAST` elementini yoxlayın.

### DAST

**DAST** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `DAST` elementini yoxlayın.

### SCA

**SCA** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `SCA` elementini yoxlayın.

### SBOM

**SBOM** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `SBOM` elementini yoxlayın.

### CI sirləri

**CI sirləri** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `CI sirləri` elementini yoxlayın.

### imzalama

**imzalama** — `DevSecOps` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `imzalama` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.packages[] | select(.cve!="none") | .name' /lab/fixtures/sbom.json
```

**Nümunə çıxış:**
```text
demo-xml-legacy
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Təhlükəsiz CI pipeline
- **CTF:** Zəif asılılığı tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- OWASP DevSecOps Guideline
- NIST SSDF (SP 800-218)

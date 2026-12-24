---
code: M30-L01
slug: m30-l01-purple-team
title: "Purple team"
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
  - M23-L08
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Purple team** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Red Emulation (ATT&CK Txxxx) -> Blue Detection Check -> Gap? -> Tune Rule -> Retest
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### emulyasiya planı

**emulyasiya planı** — `Purple team` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `emulyasiya planı` elementini yoxlayın.

### Atomic Red Team lab

**Atomic Red Team lab** — `Purple team` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `Atomic Red Team lab` elementini yoxlayın.

### coverage

**coverage** — `Purple team` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `coverage` elementini yoxlayın.

### boşluq analizi

**boşluq analizi** — `Purple team` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `boşluq analizi` elementini yoxlayın.

### retest

**retest** — `Purple team` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `retest` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.detected==false) | .technique' /lab/fixtures/coverage.json
```

**Nümunə çıxış:**
```text
T1053.005
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Texnikanı icra et və aşkarla
- **CTF:** Coverage boşluğunu bağla
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- MITRE ATT&CK Evaluations
- Atomic Red Team

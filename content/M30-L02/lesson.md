---
code: M30-L02
slug: m30-l02-tehlukesizlik-arxitekturasi
title: "Təhlükəsizlik arxitekturası"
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
  - M30-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Təhlükəsizlik arxitekturası** Red və Blue Team biliklərini vahid strategiya, arxitektura və karyera planında birləşdirir.

### İş Axını Diaqramı

```text
Identity + Device Trust -> Micro-Segmentation -> Least Privilege -> Vault Secrets -> Central Logs
```

<!-- section:concepts -->
## Əsas Alt Mövzular

### Zero Trust

**Zero Trust** — `Təhlükəsizlik arxitekturası` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `Zero Trust` elementini yoxlayın.

### defense in depth

**defense in depth** — `Təhlükəsizlik arxitekturası` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `defense in depth` elementini yoxlayın.

### seqmentasiya

**seqmentasiya** — `Təhlükəsizlik arxitekturası` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `seqmentasiya` elementini yoxlayın.

### sirr idarəsi

**sirr idarəsi** — `Təhlükəsizlik arxitekturası` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `sirr idarəsi` elementini yoxlayın.

### log dizaynı

**log dizaynı** — `Təhlükəsizlik arxitekturası` istiqamətində yekun peşəkar bacarığın mühüm hissəsidir.

- **Praktik yoxlama:** `/lab/fixtures/` altındakı dataset üzərində `log dizaynı` elementini yoxlayın.


<!-- section:commands -->
## Praktik Əmr və Nümunə Çıxış

```bash
jq -r '.[] | select(.spof==true) | .component' /lab/fixtures/arch.json
```

**Nümunə çıxış:**
```text
shared_db_no_backup
```

<!-- section:security -->
## Hücum, Aşkarlama və Müdafiə

- **Hücum (Red):** Realist ATT&CK ssenarisini icazəli mühitdə icra edin.
- **Aşkarlama (Blue):** Hər ssenarinin SIEM/EDR qaydasını yoxlayın.
- **Müdafiə (Purple):** Boşluqları bağlayıb retest və sənədləşdirmə aparın.

<!-- section:lab -->
## Laboratoriya və CTF Tapşırığı

- **Lab:** Şirkət arxitekturası çək
- **CTF:** Dizayndakı tək nöqtə riskini tap
- **Yoxlama faylı:** `/lab/workspace/answer.txt`

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Yoxlanma tarixi: `2026-12-24`

**Rəsmi mənbələr:**
- NIST SP 800-207 Zero Trust Architecture

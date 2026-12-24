---
code: M04-L01
slug: m04-l01-bash
title: "Bash"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M03-L05
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Bash (Bourne Again Shell)** Linux-da avtomatlaşdırmanın, backup skriptlərinin və insident cavab alətlərinin əsas dilidir. Eyni zamanda təhlükəsiz yazılmamış Bash skriptləri (dırnaqsız dəyişənlər, `eval`, yoxlanmamış istifadəçi girişi) **Command Injection** və **Privilege Escalation** zəifliklərinin ən geniş yayılmış mənbəyidir.

### Gündəlik həyatdan bənzətmə (Analogy)

- **`set -euo pipefail`:** Avtomobilin təhlükəsizlik kəməri və əyləcidir — əgər yolda bir detal qopsa (`-e`), naməlum dəyişən çıxsa (`-u`) və ya zəncirdə (`|`) səhv baş versə (`pipefail`), maşın uçuruma getmədən dərhal dayanır!
- **Quoting (`"$var"`):** Mətni qutuya qoymaqdır — qutu olmasa boşluq olan fayl adı (`my file.txt`) iki ayrı arqumentə parçalanır.

### Bash Skript İcra Axını Diaqramı

```text
[#!/usr/bin/env bash] -> [set -euo pipefail] -> [Dəyişən "${VAR}"]
                                                         |
                                      [Exit Code ($?) == 0 ?] ---> Bəli: Davam et
                                                         | Xeyr (-e)
                                                         v
                                                   [Dərhal Dayan]
```

<!-- section:subtopic-variables -->
## 1. Dəyişənlər (Variables)

Bash-da `=` ətrafında **boşluq qoyulmur**: `NAME="cyberlab"`. Dəyişəni oxuyanda həmişə `"${NAME}"` yazın.

<!-- section:subtopic-conditionals -->
## 2. Şərtlər (`if ... [[ ... ]]`)

Müasir Bash-da `[ ... ]` əvəzinə **`[[ ... ]]`** istifadə edin — boş dəyişənlərdə və boşluqlarda daha təhlükəsizdir (`-f` fayl var, `-d` qovluq var, `-z` boşdur, `-eq` rəqəm bərabərliyi).

<!-- section:subtopic-loops -->
## 3. Dövrlər (`for`, `while`)

```bash
for f in /etc/hosts /etc/passwd; do
    echo "Fayl: ${f}"
done
```
- Fayılları sətir-sətir oxumaq üçün `while IFS= read -r line; do ... done < file` istifadə edin (`for line in $(cat ...)` boşluqlarda qırılır!).

<!-- section:subtopic-functions -->
## 4. Funksiyalar (`function` & `local`)

Funksiya daxilində dəyişənlərin qlobal mühitə sızmaması üçün mütləq **`local`** açar sözünü yazın.

<!-- section:subtopic-exit-code -->
## 5. Exit Code (`$?`)

Hər komanda bitdikdə `0` (uğur) və ya `1–255` (xəta) qaytarır; **`$?`** son komandanın nəticəsidir.

<!-- section:subtopic-strict-mode -->
## 6. `set -euo pipefail` (Strict Mode)

- **`-e`:** Hər hansı komanda non-zero qaytarsa skripti dərhal dayandır.
- **`-u`:** Təyin olunmamış dəyişənə müraciətdə xəta ver (məs. `rm -rf "$UNSET_DIR/"` fəlakətinin qarşısını alır!).
- **`-o pipefail`:** Pipe zəncirində (`cmd1 | cmd2`) sonuncudan əvvəlki komanda düşsə belə xətanı qoruyub saxla.

<!-- section:subtopic-quoting -->
## 7. Quoting (`"..."` vs `'...'`)

- **Tək dırnaq (`'...'`):** Heç bir dəyişən və `$()` genişləndirmir (tam literal).
- **Qoşa dırnaq (`"..."`):** `"$VAR"` dəyərini genişləndirir, lakin boşluqlara görə söz bölməsini (word splitting) və globbing-i (`*`) bloklayır.

```bash
FILE="my report.txt"
printf '%s\n' "${FILE}"
```

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`VAR = "val"` xətası (`VAR: command not found`):** `=` ətrafında boşluq olmamalıdır (`VAR="val"`).
2. **`set -e` altında `grep` tapmayanda skript ölür:** `grep` heç nə tapmayanda `1` qaytarır — `grep ... || true` istifadə edin.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** **Command Injection** (`eval "$USER_INPUT"`, `bash -c "$INPUT"`), **Word Splitting / Wildcard Injection** (`tar cf backup.tar *` içində `--checkpoint-action=exec=...` adlı fayl!), **Unquoted `$DIR` (`rm -rf $DIR/*`)**.
- **Aşkarlama (Blue Team):** `shellcheck` statik analizi ilə skriptlərdə dırnaqsız dəyişənləri (`SC2086`) və `eval` istifadəsini tapmaq.
- **Müdafiə (Hardening):** `#!/usr/bin/env bash` + `set -euo pipefail`, bütün dəyişənləri `"${var}"` şəklində yazmaq, `eval` qadağan etmək, `tar`/`rm` əmrlərində `--` (option end marker) işlətmək.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/workspace/backup.sh` adlı təhlükəsiz backup skripti yazın (`set -euo pipefail`, `local`, `"${var}"` quoting).
- **CTF:** `/lab/fixtures/broken_backup.sh` skriptindəki quoting, `=` boşluq və `set -euo pipefail` səhvlərini düzəldib icra edin və flagı `/workspace/bash_result.txt` faylına çıxarın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- `set -euo pipefail`, `[[ ... ]]`, `local` və `"${VAR}"` quoting təhlükəsiz Bash skriptinin dörd sütunudur.
- **Rəsmi mənbələr:** GNU Bash Manual (`gnu.org/software/bash/manual`), ShellCheck Wiki (`shellcheck.net`).
- **Yoxlanma tarixi:** `2026-12-24`

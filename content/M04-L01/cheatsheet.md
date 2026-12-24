# M04-L01 Cheat Sheet — Bash

| Konstruksiya | İzah |
|---|---|
| `#!/usr/bin/env bash` + `set -euo pipefail` | Sərt rejim (xəta/unset/pipe) |
| `NAME="value"` | `=` ətrafında boşluq yoxdur |
| `"${NAME}"` | Təhlükəsiz quoting |
| `if [[ -f "${FILE}" ]]; then ... fi` | Fayl yoxlaması |
| `local x="1"` | Funksiya daxili lokal dəyişən |
| `$?` | Son komandanın exit kodu (`0` = uğur) |

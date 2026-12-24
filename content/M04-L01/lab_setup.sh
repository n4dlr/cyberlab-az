#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'SH' > /lab/fixtures/broken_backup.sh
#!/usr/bin/env bash
# Səhv 1: strict mode yoxdur
# Səhv 2: = ətrafında boşluq var
# Səhv 3: boşluqlu fayl adı quoting olmadan istifadə olunub
BACKUP_NAME = "my backup"
SOURCE_TEXT="CYBERLAB-BASH-STRICT-QUOTED-2026"

write_backup() {
  target_dir=/workspace/backup_out
  mkdir -p $target_dir
  printf "%s\n" $SOURCE_TEXT > $target_dir/$BACKUP_NAME.txt
  cp $target_dir/$BACKUP_NAME.txt /workspace/bash_result.txt
}

write_backup
SH

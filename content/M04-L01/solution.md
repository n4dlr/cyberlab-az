# M04-L01 İstinad Həll (Solution)

```bash
cat <<'SH' > /workspace/backup.sh
#!/usr/bin/env bash
set -euo pipefail

BACKUP_NAME="my backup"
SOURCE_TEXT="CYBERLAB-BASH-STRICT-QUOTED-2026"

write_backup() {
  local target_dir="/workspace/backup_out"
  mkdir -p "${target_dir}"
  printf "%s\n" "${SOURCE_TEXT}" > "${target_dir}/${BACKUP_NAME}.txt"
  cp "${target_dir}/${BACKUP_NAME}.txt" "/workspace/bash_result.txt"
}

write_backup
SH
chmod +x /workspace/backup.sh
/workspace/backup.sh
python3 /lab/verify.py
```

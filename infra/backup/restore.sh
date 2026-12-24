#!/usr/bin/env bash
set -euo pipefail

# CyberLab AZ PostgreSQL restore script
# Usage: ./infra/backup/restore.sh <backup_file.sql.gz>

BACKUP_FILE="${1:-}"
if [[ -z "${BACKUP_FILE}" || ! -f "${BACKUP_FILE}" ]]; then
  echo "Usage: $0 <backup_file.sql.gz>" >&2
  exit 1
fi

if [[ -f "${BACKUP_FILE}.sha256" ]]; then
  sha256sum -c "${BACKUP_FILE}.sha256"
fi

gzip -dc "${BACKUP_FILE}" | docker compose exec -T postgres sh -c \
  'psql -v ON_ERROR_STOP=1 -U "${POSTGRES_USER:-cyberlab}" -d "${POSTGRES_DB:-cyberlab}"'

echo "Restore completed from: ${BACKUP_FILE}"

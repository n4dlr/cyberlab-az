#!/usr/bin/env bash
set -euo pipefail

# CyberLab AZ PostgreSQL backup script
# Usage: ./infra/backup/backup.sh [output_dir]

BACKUP_DIR="${1:-./backups}"
TIMESTAMP="$(date -u +%Y%m%dT%H%M%SZ)"
OUT_FILE="${BACKUP_DIR}/cyberlab_pg_${TIMESTAMP}.sql.gz"

mkdir -p "${BACKUP_DIR}"
docker compose exec -T postgres sh -c 'pg_dump -U "${POSTGRES_USER:-cyberlab}" -d "${POSTGRES_DB:-cyberlab}"' \
  | gzip -9 > "${OUT_FILE}"

sha256sum "${OUT_FILE}" > "${OUT_FILE}.sha256"
echo "Backup created: ${OUT_FILE}"
echo "Checksum saved: ${OUT_FILE}.sha256"

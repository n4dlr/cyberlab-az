#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/image_sbom.json
{
  "image": "demo/webapp:1.0",
  "vulnerabilities": [
    {"cve": "CVE-2024-0001", "pkg": "curl", "severity": "LOW"},
    {"cve": "CVE-2025-9999", "pkg": "openssl-legacy", "severity": "CRITICAL"},
    {"cve": "CVE-2024-1234", "pkg": "zlib", "severity": "MEDIUM"}
  ]
}
JSON

cat <<'JSON' > /lab/fixtures/s3_buckets.json
[
  {"bucket": "corp-private-logs", "public_read": false, "objects": {"readme.txt": "Private"}},
  {"bucket": "corp-public-backup-leak", "public_read": true, "objects": {"db_backup.txt": "CYBERLAB-CLOUD-OPEN-BUCKET-2026"}},
  {"bucket": "corp-encrypted-vault", "public_read": false, "objects": {"vault.key": "REDACTED"}}
]
JSON

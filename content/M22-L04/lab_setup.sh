#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/win_services.json
[
  {"service":"Spooler","unquoted":false},
  {"service":"LabBackupSvc","unquoted":true}
]
EOF
chmod -R a+rX /lab/fixtures

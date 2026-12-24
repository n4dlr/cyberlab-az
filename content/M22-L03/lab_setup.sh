#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/privesc_audit.json
[
  {"path":"/usr/bin/passwd","writable_by_user":false},
  {"path":"/opt/jobs/backup.sh","writable_by_user":true}
]
EOF
chmod -R a+rX /lab/fixtures

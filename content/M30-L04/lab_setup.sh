#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/controls.json
[
  {"control":"ENCRYPT_AT_REST","status":"compliant"},
  {"control":"MFA_ADMIN_REQUIRED","status":"non_compliant"}
]
EOF
chmod -R a+rX /lab/fixtures

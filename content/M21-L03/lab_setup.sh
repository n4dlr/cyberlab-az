#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/cookies.json
[
  {"name":"csrf_token","httponly":true,"secure":true},
  {"name":"lab_session_demo","httponly":false,"secure":true}
]
EOF
chmod -R a+rX /lab/fixtures

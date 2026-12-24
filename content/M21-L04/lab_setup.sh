#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/endpoints.json
[
  {"url":"https://api.lab.local/status","exposure":"public","allowlist":true},
  {"url":"http://127.0.0.1:9001/meta","exposure":"internal_only","allowlist":false}
]
EOF
chmod -R a+rX /lab/fixtures

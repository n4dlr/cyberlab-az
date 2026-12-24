#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/coverage.json
[
  {"technique":"T1059.001","detected":true},
  {"technique":"T1053.005","detected":false}
]
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/checksec_sim.json
[
  {"binary":"nginx","canary":true,"nx":true},
  {"binary":"legacy_parser","canary":false,"nx":false}
]
EOF
chmod -R a+rX /lab/fixtures

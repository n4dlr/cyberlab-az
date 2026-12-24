#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/se_cases.json
[
  {"id":"MSG-301","indicator":"normal_internal"},
  {"id":"MSG-309","indicator":"domain_mismatch"}
]
EOF
chmod -R a+rX /lab/fixtures

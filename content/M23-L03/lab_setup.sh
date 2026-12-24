#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/topology.json
[
  {"zone":"A","host":"dmz-web-01"},
  {"zone":"B","host":"app-mid-01"},
  {"zone":"C","host":"vault-core-01"}
]
EOF
chmod -R a+rX /lab/fixtures

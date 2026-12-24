#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/certs.json
[
  {"cert":"BTL1","track":"blue","entry":true},
  {"cert":"OSCP","track":"red","entry":false}
]
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/nmap_sim.json
[
  {"port":80,"service":"http","state":"open"},
  {"port":443,"service":"https","state":"open"},
  {"port":2222,"service":"ssh","state":"open"}
]
EOF
chmod -R a+rX /lab/fixtures

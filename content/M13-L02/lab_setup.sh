#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/sandbox_trace.log
OPEN /tmp/sim_state.lock
WRITE /tmp/sim_state.lock 16 bytes
DNS_QUERY c2-beacon.lab.invalid
CLOSE /tmp/sim_state.lock
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/capstone_summary.json
{"stages":["recon","detect","respond","harden","report"],"final_token":"CYBERLAB-CAPSTONE-2026-AZ"}
EOF
chmod -R a+rX /lab/fixtures

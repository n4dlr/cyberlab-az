#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/ad_audit.json
[
  {"account":"WRK-01$","unconstrained_delegation":false,"smb_signing":true},
  {"account":"SRV-APP02$","unconstrained_delegation":true,"smb_signing":false}
]
EOF
chmod -R a+rX /lab/fixtures

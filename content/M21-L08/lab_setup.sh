#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/logic.json
[
  {"endpoint":"/api/profile","type":"none","risk":"low"},
  {"endpoint":"/api/redeem-coupon","type":"race_condition","risk":"high"}
]
EOF
chmod -R a+rX /lab/fixtures

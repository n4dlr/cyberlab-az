#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/auth_flows.json
[
  {"flow":"oauth_pkce_v2","single_use":true},
  {"flow":"legacy_reset_v1","single_use":false}
]
EOF
chmod -R a+rX /lab/fixtures

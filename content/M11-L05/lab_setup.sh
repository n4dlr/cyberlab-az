#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/canary_alerts.json
[
  {"resource":"intranet_home","user":"alice","ts":"2026-12-24T08:00:00Z"},
  {"resource":"canary_db_creds","user":"svc_contractor","ts":"2026-12-24T08:12:44Z"}
]
EOF
chmod -R a+rX /lab/fixtures

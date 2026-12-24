#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/alerts.json
[
  {"id":"ALT-101","severity":"low","src":"10.10.1.5","event":"healthcheck_ping","verdict":"FP"},
  {"id":"ALT-102","severity":"medium","src":"10.10.2.8","event":"scheduled_backup","verdict":"FP"},
  {"id":"ALT-104","severity":"critical","src":"198.51.100.44","event":"encoded_powershell_lsass","verdict":"TP"},
  {"id":"ALT-105","severity":"high","src":"10.10.3.2","event":"vuln_scanner_authorized","verdict":"FP"}
]
EOF
chmod -R a+rX /lab/fixtures

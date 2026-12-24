#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/persistence.json
[
  {"entry":"/etc/cron.d/logrotate","authorized":true},
  {"entry":"/etc/cron.d/sim_beacon","authorized":false}
]
EOF
chmod -R a+rX /lab/fixtures

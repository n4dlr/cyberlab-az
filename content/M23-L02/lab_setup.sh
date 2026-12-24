#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/tgs_events.json
[
  {"spn":"HTTP/web01.lab.local","enc":"AES256","gmsa":true},
  {"spn":"MSSQL/db01.lab.local","enc":"RC4_0x17","gmsa":false}
]
EOF
chmod -R a+rX /lab/fixtures

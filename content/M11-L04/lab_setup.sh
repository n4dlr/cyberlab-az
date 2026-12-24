#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/startup.json
[
  {"name":"systemd-journald","path":"/usr/lib/systemd/systemd-journald","persistence":false},
  {"name":"updater_hidden","path":"/tmp/.cache/update.sh","persistence":true}
]
EOF
chmod -R a+rX /lab/fixtures

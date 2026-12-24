#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/wazuh_alerts.json
[
  {"rule_id":"5710","rule_level":5,"desc":"sshd: attempt to login non-existent user"},
  {"rule_id":"100501","rule_level":13,"desc":"Custom: Sudo shadow file access detected"},
  {"rule_id":"502","rule_level":3,"desc":"Wazuh server started"}
]
EOF
chmod -R a+rX /lab/fixtures

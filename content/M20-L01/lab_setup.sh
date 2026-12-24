#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/scope.json
[
  {"target":"10.20.1.10","in_scope":true},
  {"target":"lab-app.internal","in_scope":true},
  {"target":"prod-bank.external.invalid","in_scope":false}
]
EOF
chmod -R a+rX /lab/fixtures

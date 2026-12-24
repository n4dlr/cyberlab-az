#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/arch.json
[
  {"component":"edge_nginx_ha","spof":false},
  {"component":"shared_db_no_backup","spof":true}
]
EOF
chmod -R a+rX /lab/fixtures

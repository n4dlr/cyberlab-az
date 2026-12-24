#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/access.log
198.51.100.9 GET /index.html 200 1024
198.51.100.9 GET /login 200 2048
198.51.100.9 GET /../../etc/passwd 403 162
198.51.100.9 GET /exports/payroll_2026.csv 200 84210
198.51.100.12 GET /health 200 2
EOF
chmod -R a+rX /lab/fixtures

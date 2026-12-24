#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/http_req.txt
POST /api/discount HTTP/1.1
Host: lab.local
X-Role: user
X-Bypass-Header: beta-review-9

amount=100
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/iam_policies.json
[
  {"role":"readonly-audit","action":"s3:GetObject","resource":"arn:aws:s3:::logs/*"},
  {"role":"dev-ci-overpriv-role","action":"*","resource":"*"}
]
EOF
chmod -R a+rX /lab/fixtures

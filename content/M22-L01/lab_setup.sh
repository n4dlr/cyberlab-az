#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/services.json
[
  {"service":"nginx-patched","cve":"none"},
  {"service":"demo-echo-svc","cve":"CVE-2026-9001"}
]
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/sbom.json
{"packages":[{"name":"openssl","version":"3.5.0","cve":"none"},{"name":"demo-xml-legacy","version":"0.9.1","cve":"CVE-2026-4411"}]}
EOF
chmod -R a+rX /lab/fixtures

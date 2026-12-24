#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/apk_manifest_sim.json
{"package":"az.cyberlab.demo","debuggable":true,"hardcoded_endpoint":"https://staging-api.lab.invalid/v1"}
EOF
chmod -R a+rX /lab/fixtures

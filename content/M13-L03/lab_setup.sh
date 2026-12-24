#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/crackme_xor.txt
# Harmless XOR(0x13) encoded check token
607275764c78766a
EOF
chmod -R a+rX /lab/fixtures

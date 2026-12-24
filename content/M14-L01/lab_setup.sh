#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/sshd_audit.conf
Port 22
PermitRootLogin yes
PasswordAuthentication yes
X11Forwarding no
EOF
chmod -R a+rX /lab/fixtures

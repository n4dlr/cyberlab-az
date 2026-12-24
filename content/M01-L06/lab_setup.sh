#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'EOF' > /lab/fixtures/weak_sshd_config
Port 22
PermitRootLogin yes
PasswordAuthentication yes
PermitEmptyPasswords yes
PubkeyAuthentication no
MaxAuthTries 20
# AUDIT-FLAG: CYBERLAB-SSHD-HARDENED-2026
EOF

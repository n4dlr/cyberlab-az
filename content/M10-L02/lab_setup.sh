#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/auth.log
2026-12-24T01:00:01Z host sshd[101]: Failed password for admin from 203.0.113.77 port 50111 ssh2
2026-12-24T01:00:03Z host sshd[102]: Failed password for admin from 203.0.113.77 port 50112 ssh2
2026-12-24T01:00:05Z host sshd[103]: Failed password for admin from 203.0.113.77 port 50113 ssh2
2026-12-24T01:00:07Z host sshd[104]: Failed password for admin from 203.0.113.77 port 50114 ssh2
2026-12-24T01:00:09Z host sshd[105]: Accepted password for svc_ops from 203.0.113.77 port 50115 ssh2
2026-12-24T01:00:15Z host sudo[110]: svc_ops : COMMAND=/usr/bin/cat /etc/shadow
EOF
chmod -R a+rX /lab/fixtures

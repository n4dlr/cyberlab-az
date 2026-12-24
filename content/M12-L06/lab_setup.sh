#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/encrypt_events.json
[
  {"host":"wrk-014","ts":"2026-12-24T03:15:10Z","ext":".locked"},
  {"host":"srv-files-03","ts":"2026-12-24T03:11:02Z","ext":".locked"},
  {"host":"wrk-021","ts":"2026-12-24T03:18:45Z","ext":".locked"}
]
EOF
chmod -R a+rX /lab/fixtures

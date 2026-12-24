#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/events.json
[
  {"host":"wrk-001","action":"dns_query"},
  {"host":"wrk-002","action":"dns_query"},
  {"host":"wrk-042","action":"dns_query"},
  {"host":"wrk-042","action":"dns_query"},
  {"host":"wrk-042","action":"dns_query"},
  {"host":"wrk-042","action":"dns_query"},
  {"host":"wrk-042","action":"dns_query"}
]
EOF
chmod -R a+rX /lab/fixtures

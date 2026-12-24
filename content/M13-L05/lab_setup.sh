#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/beacon_stats.json
[
  {"host":"wrk-010","interval_mean_sec":42.5,"interval_std_sec":38.1},
  {"host":"wrk-088","interval_mean_sec":60.0,"interval_std_sec":0.8},
  {"host":"wrk-091","interval_mean_sec":120.3,"interval_std_sec":54.2}
]
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/stix_bundle.json
{
  "type": "bundle",
  "objects": [
    {"type":"indicator","pattern":"[ipv4-addr:value = '198.51.100.55']"},
    {"type":"attack-pattern","name":"PowerShell","external_id":"T1059.001"}
  ]
}
EOF
chmod -R a+rX /lab/fixtures

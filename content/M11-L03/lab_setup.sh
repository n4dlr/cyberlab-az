#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/eve.json
{"event_type":"alert","alert":{"signature_id":2000010,"signature":"Normal TLS"},"dns":{"rrname":"portal.lab"}}
{"event_type":"alert","alert":{"signature_id":2001001,"signature":"Anomalous DNS TXT Tunnel"},"dns":{"rrname":"exfil.invalid.lab"}}
EOF
chmod -R a+rX /lab/fixtures

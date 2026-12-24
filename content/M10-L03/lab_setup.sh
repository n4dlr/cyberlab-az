#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/sysmon.json
[
  {"event_id":1,"parent":"explorer.exe","child":"chrome.exe","user":"corp\\ali"},
  {"event_id":1,"parent":"winword.exe","child":"powershell.exe","user":"corp\\leyla"},
  {"event_id":3,"parent":"chrome.exe","dest":"10.0.0.5:443"},
  {"event_id":10,"source":"powershell.exe","target":"lsass.exe"}
]
EOF
chmod -R a+rX /lab/fixtures

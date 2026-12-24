#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/rule.yml
title: Suspicious Base64 Encoded PowerShell
id: sig-2026-001
status: experimental
logsource:
  category: process_creation
  product: windows
detection:
  selection:
    CommandLine|contains: "-EncodedCommand"
  condition: selection
level: high
EOF
chmod -R a+rX /lab/fixtures

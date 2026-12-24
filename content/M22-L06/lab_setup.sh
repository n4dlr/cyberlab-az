#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/wifi_audit.json
[
  {"ssid":"Corp_WPA3","protocol":"WPA3-SAE"},
  {"ssid":"Guest_Legacy_Lab","protocol":"WPA2-PSK-weak"}
]
EOF
chmod -R a+rX /lab/fixtures

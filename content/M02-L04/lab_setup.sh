#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/routing_table.json
{
  "flag": "CYBERLAB-ROUTE-LPM-FIXED-2026",
  "routes": [
    {"dst": "10.10.0.0/24", "via": "direct", "dev": "eth0"},
    {"dst": "10.20.0.0/24", "via": "10.10.0.2", "dev": "eth0"},
    {"dst": "10.99.0.0/24", "via": "10.0.0.254", "dev": "eth0", "note": "BROKEN_BLACKHOLE_SHOULD_BE_10.10.0.2"}
  ]
}
JSON

#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/hosts_targets.json
[
  {"ip": "10.42.8.45", "flag": "DECOY-1"},
  {"ip": "10.42.8.110", "flag": "DECOY-2"},
  {"ip": "10.42.8.149", "flag": "CYBERLAB-SUBNET-CIDR26-2026"},
  {"ip": "10.42.8.210", "flag": "DECOY-3"}
]
JSON

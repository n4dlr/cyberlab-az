#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/risk_scenarios.json
[
  {"id": "R-01", "title": "Internal wiki HTTP header info leak", "likelihood": 2, "impact": 1, "flag": "DECOY-1"},
  {"id": "R-02", "title": "Outdated printer firmware in isolated VLAN", "likelihood": 1, "impact": 2, "flag": "DECOY-2"},
  {"id": "R-03", "title": "Internet-facing Admin Panel without 2FA and with default credentials", "likelihood": 5, "impact": 5, "flag": "CYBERLAB-RISK-MATRIX-25-2026"},
  {"id": "R-04", "title": "Missing README badge", "likelihood": 1, "impact": 1, "flag": "DECOY-4"}
]
JSON

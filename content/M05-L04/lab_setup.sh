#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/incident_trace.json
{
  "flag": "CYBERLAB-MITRE-STRIDE-MAP-2026",
  "steps": [
    {"step": 1, "description": "User opened malicious phishing email attachment", "expected_technique": "T1566"},
    {"step": 2, "description": "Attachment spawned encoded PowerShell command", "expected_technique": "T1059.001"},
    {"step": 3, "description": "Payload created a Windows Scheduled Task for persistence", "expected_technique": "T1053.005"}
  ]
}
JSON

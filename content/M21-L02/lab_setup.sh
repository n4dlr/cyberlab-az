#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
if ! curl -sf http://127.0.0.1:8088/health >/dev/null 2>&1; then
  nohup python3 /opt/cyberlab/vuln_app.py >/tmp/vuln_app.log 2>&1 &
  for _ in $(seq 1 20); do
    curl -sf http://127.0.0.1:8088/health >/dev/null 2>&1 && break
    sleep 0.1
  done
fi

#!/usr/bin/env bash
set -euo pipefail

# Start local-only (127.0.0.1:8088) intentionally vulnerable web lab target
python3 /opt/cyberlab/vuln_app.py >/tmp/vuln_app.log 2>&1 &
exec sleep infinity

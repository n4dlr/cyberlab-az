#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${1:-http://127.0.0.1:8080}"
echo "=== Load Test: ${BASE_URL}/ (n=200, c=20) ==="
ab -n 200 -c 20 -q "${BASE_URL}/"
echo "=== Load Test: ${BASE_URL}/login (n=100, c=10) ==="
ab -n 100 -c 10 -q "${BASE_URL}/login"

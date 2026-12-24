#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/report_rubric.json
{"required_sections":["executive_summary","finding","evidence","cvss","remediation","retest"]}
EOF
chmod -R a+rX /lab/fixtures

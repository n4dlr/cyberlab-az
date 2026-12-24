#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/vulns.json
[
  {"cve":"CVE-2026-0001","cvss":9.8,"epss":0.02,"kev":false,"exposed":false},
  {"cve":"CVE-2026-1004","cvss":8.8,"epss":0.91,"kev":true,"exposed":true},
  {"cve":"CVE-2026-0077","cvss":7.5,"epss":0.15,"kev":false,"exposed":true}
]
EOF
chmod -R a+rX /lab/fixtures

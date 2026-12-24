#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/doc_meta.json
{"filename":"annual_report.pdf","creator":"LibreOffice","author_hint":"internal-git-ci-01"}
EOF
chmod -R a+rX /lab/fixtures

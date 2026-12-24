#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/uploads.json
[
  {"handler":"invoice_pdf_safe","outside_webroot":true},
  {"handler":"avatar_raw_save","outside_webroot":false}
]
EOF
chmod -R a+rX /lab/fixtures

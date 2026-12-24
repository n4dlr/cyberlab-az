#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/ir_steps.txt
1. preparation
2. detection
3. containment
4. eradication
5. recovery
6. lessons_learned
EOF
chmod -R a+rX /lab/fixtures

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/notes_api.json
[
  {"id":"note-101","owner":"test_alice","checked_owner":true},
  {"id":"note-204","owner":"test_bob","checked_owner":false}
]
EOF
chmod -R a+rX /lab/fixtures

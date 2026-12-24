#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
cat <<'EOF' > /lab/fixtures/ad_graph.json
{"edges":[{"src":"ALICE","rel":"MemberOf","dst":"Users"},{"src":"SVC_HELPDESK","rel":"GenericAll","dst":"DomainAdmins"}]}
EOF
chmod -R a+rX /lab/fixtures

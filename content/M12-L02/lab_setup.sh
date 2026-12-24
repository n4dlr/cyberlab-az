#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
echo "immutable-record-v1" > /lab/fixtures/evidence_a.bin
echo "tampered-record-v2" > /lab/fixtures/evidence_b.bin
sha256sum /lab/fixtures/evidence_a.bin | awk '{print $1 "  evidence_a.bin"}' > /lab/fixtures/manifest.sha256
sha256sum /lab/fixtures/evidence_a.bin | awk '{print $1 "  evidence_b.bin"}' >> /lab/fixtures/manifest.sha256
chmod -R a+rX /lab/fixtures

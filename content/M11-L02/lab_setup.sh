#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
mkdir -p /lab/fixtures/samples
echo "normal report data" > /lab/fixtures/samples/benign1.txt
echo "hello world" > /lab/fixtures/samples/benign2.txt
echo "SYNTH_LAB_MARKER_9918" > /lab/fixtures/samples/target.bin
cat <<'EOF' > /lab/fixtures/detect.yar
rule SuspiciousMarker {
    meta:
        description = "Harmless lab marker rule"
    strings:
        $m = "SYNTH_LAB_MARKER_9918"
    condition:
        $m
}
EOF
chmod -R a+rX /lab/fixtures

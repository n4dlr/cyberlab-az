#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
printf 'X5O!P%%@AP[4\PZX54(P^)7CC)7}$EICAR-STANDARD-ANTIVIRUS-TEST-FILE!$H+H*\n' > /lab/fixtures/eicar_safe.txt
printf '\x7fELF_SIM_PADDING_000CFG_KEY=alpha_telemetry_77\x00END' > /lab/fixtures/benign_sim.bin
chmod -R a+rX /lab/fixtures

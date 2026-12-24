#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
printf '\x00\x00\x00\xff\xfeRECOVERED:budget_q4.pdf\x00\x00END' > /lab/fixtures/disk_slice.raw
chmod -R a+rX /lab/fixtures

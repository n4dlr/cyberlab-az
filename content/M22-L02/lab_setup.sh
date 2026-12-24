#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
printf "password\n123456\ncyberlab2026\nadmin\n" > /lab/fixtures/wordlist.txt
printf "cyberlab2026" | sha256sum | awk '{print $1}' > /lab/fixtures/target.sha256
chmod -R a+rX /lab/fixtures

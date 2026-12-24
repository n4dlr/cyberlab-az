#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
printf "pid_4_System\npid_612_explorer.exe\npid_880_lsass.exe\n" > /lab/fixtures/pslist.txt
printf "pid_4_System\npid_612_explorer.exe\npid_880_lsass.exe\npid_4412_svch0st.exe\n" > /lab/fixtures/psscan.txt
chmod -R a+rX /lab/fixtures

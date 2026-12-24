#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'REG' > /lab/fixtures/registry_export.reg
Windows Registry Editor Version 5.00

[HKEY_CURRENT_USER\Software\Microsoft\Windows\CurrentVersion\Run]
"SecurityHealth"="C:\\Windows\\System32\\SecurityHealthSystray.exe"
"OneDrive"="\"C:\\Program Files\\Microsoft OneDrive\\OneDrive.exe\" /background"
"UpdaterSvcHost"="C:\\Users\\Analyst\\AppData\\Roaming\\svchost_upd.exe --tag CYBERLAB-REG-RUN-PERSIST-2026"
REG

cat <<'JSON' > /lab/fixtures/autoruns_export.json
[
  {"entry": "SecurityHealth", "signer": "Microsoft Windows", "verified": true, "path": "C:\\Windows\\System32\\SecurityHealthSystray.exe"},
  {"entry": "OneDrive", "signer": "Microsoft Corporation", "verified": true, "path": "C:\\Program Files\\Microsoft OneDrive\\OneDrive.exe"},
  {"entry": "UpdaterSvcHost", "signer": "Unsigned", "verified": false, "path": "C:\\Users\\Analyst\\AppData\\Roaming\\svchost_upd.exe"}
]
JSON

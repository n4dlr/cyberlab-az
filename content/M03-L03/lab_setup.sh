#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'JSON' > /lab/fixtures/evtx_events.json
[
  {"event_id": 4625, "channel": "Security", "ip": "10.88.14.9", "user": "svc_backup", "ts": "2026-12-24T09:00:01Z"},
  {"event_id": 4625, "channel": "Security", "ip": "10.88.14.9", "user": "svc_backup", "ts": "2026-12-24T09:00:02Z"},
  {"event_id": 4625, "channel": "Security", "ip": "10.88.14.9", "user": "svc_backup", "ts": "2026-12-24T09:00:03Z"},
  {"event_id": 4624, "channel": "Security", "ip": "10.88.14.9", "user": "svc_backup", "logon_type": 10, "ts": "2026-12-24T09:00:05Z"},
  {"event_id": 4688, "channel": "Security", "user": "svc_backup", "process": "powershell.exe", "command_line": "powershell.exe -NoP -c Write-Output CYBERLAB-EVTX-4625-4624-2026", "ts": "2026-12-24T09:00:07Z"},
  {"event_id": 7045, "channel": "System", "service_name": "UpdateHelper", "image_path": "C:\\ProgramData\\upd.exe", "ts": "2026-12-24T09:00:10Z"}
]
JSON

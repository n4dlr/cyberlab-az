#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'EOF' > /lab/fixtures/broken_app.service
[Unit]
Description=Broken Sample App

[Service]
User=root
ExecStart=/nonexistent/wrong_path.py
Restart=always

[Install]
WantedBy=multi-user.target
EOF

cat <<'EOF' > /lab/fixtures/crontab_dump.txt
0 3 * * * root /usr/local/bin/rotate_logs.sh
*/10 * * * * root /usr/bin/systemd-tmpfiles --clean
* * * * * root /tmp/.kworker_persist.sh --beacon 10.66.6.6
15 4 * * 0 root /usr/local/bin/verify_backups.sh
EOF

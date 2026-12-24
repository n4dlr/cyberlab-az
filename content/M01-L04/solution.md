# M01-L04 İstinad Həll (Solution)

```bash
cat <<'EOF' > /workspace/fixed_app.service
[Unit]
Description=Hardened Sample App

[Service]
User=student
ExecStart=/usr/bin/python3 /workspace/app_worker.py
NoNewPrivileges=true
Restart=on-failure

[Install]
WantedBy=multi-user.target
EOF

cat <<'JSON' > /workspace/cron_audit.json
{
  "suspicious_line": "* * * * * root /tmp/.kworker_persist.sh --beacon 10.66.6.6",
  "suspicious_script": "/tmp/.kworker_persist.sh"
}
JSON
python3 /lab/verify.py
```

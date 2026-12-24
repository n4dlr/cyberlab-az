# M01-L06 İstinad Həll (Solution)

```bash
ssh-keygen -t ed25519 -a 64 -f /workspace/student_ed25519 -N "" -C "student@cyberlab"
chmod 0600 /workspace/student_ed25519

cat <<'EOF' > /workspace/hardened_sshd_config
Port 22
PermitRootLogin no
PasswordAuthentication no
PermitEmptyPasswords no
PubkeyAuthentication yes
MaxAuthTries 3
EOF

FLAG=$(grep -Eo 'CYBERLAB-[A-Z0-9-]+' /lab/fixtures/weak_sshd_config)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/sshd_audit.json").write_text(json.dumps({
    "issues": ["PermitRootLogin yes", "PasswordAuthentication yes", "PermitEmptyPasswords yes"],
    "flag": "${FLAG}",
}, indent=2))
PY
python3 /lab/verify.py
```

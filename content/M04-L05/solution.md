# M04-L05 İstinad Həll (Solution)

```bash
mkdir -p /workspace/conflict_repo
git -C /workspace/conflict_repo init -b main
git -C /workspace/conflict_repo config user.email "student@cyberlab.local"
git -C /workspace/conflict_repo config user.name "Student"
echo "line=base" > /workspace/conflict_repo/app.conf
git -C /workspace/conflict_repo add app.conf
git -C /workspace/conflict_repo commit -m "base"

git -C /workspace/conflict_repo switch -c feature
echo "line=feature" > /workspace/conflict_repo/app.conf
git -C /workspace/conflict_repo commit -am "feature change"

git -C /workspace/conflict_repo switch main
echo "line=main" > /workspace/conflict_repo/app.conf
git -C /workspace/conflict_repo commit -am "main change"

git -C /workspace/conflict_repo merge feature || true
echo "line=resolved" > /workspace/conflict_repo/app.conf
git -C /workspace/conflict_repo add app.conf
git -C /workspace/conflict_repo commit -m "Resolve merge conflict"

FLAG=$(git -C /lab/fixtures/leaked_repo log -p | grep -Eo 'CYBERLAB-[A-Z0-9-]+' | head -n 1)
python3 - <<PY
import json
from pathlib import Path
Path("/workspace/git_report.json").write_text(json.dumps({"flag": "${FLAG}"}, indent=2))
PY
python3 /lab/verify.py
```

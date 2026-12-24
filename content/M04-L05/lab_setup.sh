#!/bin/bash
set -eu
mkdir -p /lab/fixtures/leaked_repo
git -C /lab/fixtures/leaked_repo init -b main >/dev/null
git -C /lab/fixtures/leaked_repo config user.email "dev@cyberlab.local"
git -C /lab/fixtures/leaked_repo config user.name "Dev"
echo "APP_ENV=prod" > /lab/fixtures/leaked_repo/config.txt
git -C /lab/fixtures/leaked_repo add config.txt
git -C /lab/fixtures/leaked_repo commit -m "Initial commit" >/dev/null

echo "SECRET_FLAG=CYBERLAB-GIT-HISTORY-LEAK-2026" > /lab/fixtures/leaked_repo/.env
git -C /lab/fixtures/leaked_repo add .env
git -C /lab/fixtures/leaked_repo commit -m "Add env" >/dev/null

git -C /lab/fixtures/leaked_repo rm .env >/dev/null
git -C /lab/fixtures/leaked_repo commit -m "Remove accidental .env" >/dev/null
chown -R student:student /lab/fixtures/leaked_repo

#!/bin/bash
set -euo pipefail
mkdir -p /lab/fixtures /lab/workspace
rm -f /lab/fixtures/app.db
sqlite3 /lab/fixtures/app.db "CREATE TABLE vaults (id INT, tag TEXT, secret TEXT); INSERT INTO vaults VALUES (1,'public','none'),(2,'lab_sqli','vault_param_query');" 
chmod -R a+rX /lab/fixtures

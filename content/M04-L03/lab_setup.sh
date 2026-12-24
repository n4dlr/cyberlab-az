#!/bin/bash
set -eu
mkdir -p /lab/fixtures
python3 - <<'PY'
import sqlite3
conn = sqlite3.connect("/lab/fixtures/company.db")
conn.executescript("""
CREATE TABLE departments (id INTEGER PRIMARY KEY, name TEXT);
CREATE TABLE users (id INTEGER PRIMARY KEY, department_id INTEGER, username TEXT, active INTEGER, is_lead INTEGER);
CREATE TABLE secrets (id INTEGER PRIMARY KEY, user_id INTEGER, flag TEXT);

INSERT INTO departments VALUES (1, 'RedTeam'), (2, 'BlueTeam'), (3, 'HR');
INSERT INTO users VALUES
  (10, 1, 'r_lead', 1, 1),
  (11, 2, 'b_old_lead', 0, 1),
  (12, 2, 'b_analyst', 1, 0),
  (13, 2, 'b_lead', 1, 1),
  (14, 3, 'hr_user', 1, 0);
INSERT INTO secrets VALUES
  (1, 10, 'DECOY-RED'),
  (2, 11, 'DECOY-INACTIVE'),
  (3, 13, 'CYBERLAB-SQL-INNER-JOIN-2026');
""")
conn.commit()
conn.close()
PY

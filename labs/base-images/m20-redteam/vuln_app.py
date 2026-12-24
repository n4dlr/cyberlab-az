#!/usr/bin/env python3
"""CyberLab AZ — Qəsdən zəif (real) veb hədəf tətbiqi.

Yalnız izolyasiyalı --network none / internal Docker lab daxilində 127.0.0.1-də işlədilir!
Daxil olan real zəiflik nümunələri:
  - GET /search?q=...          (SQL Injection — SQLite)
  - GET /api/notes?id=...      (IDOR / BOLA — ownership yoxlaması yoxdur)
  - GET /greet?name=...        (Reflected XSS — HTML escaping yoxdur)
  - GET /fetch?url=...         (SSRF — daxili /internal/metadata endpointi)
  - GET /health                (Healthcheck)
"""

from http.server import BaseHTTPRequestHandler, HTTPServer
from urllib.parse import parse_qs, urlparse
import json
import sqlite3

DB = sqlite3.connect(":memory:", check_same_thread=False)
DB.execute("CREATE TABLE products (id INT, name TEXT, secret_note TEXT)")
DB.executemany(
    "INSERT INTO products VALUES (?, ?, ?)",
    [
        (1, "Firewall Appliance", "public"),
        (2, "SIEM License", "public"),
        (99, "INTERNAL_VAULT", "FLAG{real_sqli_sqlite_lab}"),
    ],
)
DB.execute("CREATE TABLE notes (id INT, owner TEXT, body TEXT)")
DB.executemany(
    "INSERT INTO notes VALUES (?, ?, ?)",
    [
        (101, "alice", "Alice public note"),
        (102, "bob_admin", "FLAG{real_idor_bola_lab}"),
    ],
)
DB.commit()


class VulnHandler(BaseHTTPRequestHandler):
    def log_message(self, format: str, *args) -> None:
        return  # No noisy access logs with flags

    def _send(self, code: int, body: str, ctype: str = "application/json") -> None:
        data = body.encode("utf-8")
        self.send_response(code)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def do_GET(self) -> None:
        parsed = urlparse(self.path)
        qs = parse_qs(parsed.query)

        if parsed.path == "/health":
            self._send(200, json.dumps({"status": "ok"}))
            return

        if parsed.path == "/internal/metadata":
            self._send(200, json.dumps({"iam_token": "FLAG{real_ssrf_metadata_lab}"}))
            return

        # 1) SQL Injection (intentionally vulnerable string concat)
        if parsed.path == "/search":
            q = qs.get("q", [""])[0]
            sql = f"SELECT id, name FROM products WHERE name LIKE '%{q}%' AND name != 'INTERNAL_VAULT'"
            try:
                rows = DB.execute(sql).fetchall()
                self._send(200, json.dumps({"results": rows}))
            except sqlite3.Error as exc:
                self._send(500, json.dumps({"error": str(exc)}))
            return

        # 2) IDOR / BOLA (intentionally missing owner check)
        if parsed.path == "/api/notes":
            note_id = qs.get("id", ["101"])[0]
            try:
                row = DB.execute("SELECT id, owner, body FROM notes WHERE id = ?", (int(note_id),)).fetchone()
            except ValueError:
                self._send(400, json.dumps({"error": "invalid id"}))
                return
            if not row:
                self._send(404, json.dumps({"error": "not found"}))
                return
            self._send(200, json.dumps({"id": row[0], "owner": row[1], "body": row[2]}))
            return

        # 3) Reflected XSS (intentionally unescaped)
        if parsed.path == "/greet":
            name = qs.get("name", ["guest"])[0]
            self._send(200, f"<html><body><h1>Salam, {name}!</h1></body></html>", "text/html; charset=utf-8")
            return

        # 4) SSRF (only resolves local lab internal path — never outbound internet)
        if parsed.path == "/fetch":
            target = qs.get("url", [""])[0]
            if target in ("http://127.0.0.1:8088/internal/metadata", "http://localhost:8088/internal/metadata"):
                self._send(200, json.dumps({"proxied": {"iam_token": "FLAG{real_ssrf_metadata_lab}"}}))
                return
            self._send(403, json.dumps({"error": "yalniz lokal lab URL-leri desteklenir"}))
            return

        self._send(404, json.dumps({"error": "endpoint not found"}))


if __name__ == "__main__":
    server = HTTPServer(("127.0.0.1", 8088), VulnHandler)
    print("CyberLab real vulnerable web target running on http://127.0.0.1:8088")
    server.serve_forever()

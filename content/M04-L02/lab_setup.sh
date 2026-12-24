#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'LOG' > /lab/fixtures/app.log
INFO Startup ok
ERROR DB timeout
INFO Health ok
ERROR Auth fail
ERROR Disk warning
INFO Done
LOG

cat <<'PY' > /lab/fixtures/mini_api.py
import json
from http.server import BaseHTTPRequestHandler, HTTPServer

PARTS = {
    "/part/1": {"chunk": "CYBERLAB-"},
    "/part/2": {"chunk": "PYTHON-API-"},
    "/part/3": {"chunk": "SOCKET-2026"},
}

class H(BaseHTTPRequestHandler):
    def do_GET(self):
        if self.path in PARTS:
            self.send_response(200)
            self.send_header("Content-Type", "application/json")
            self.end_headers()
            self.wfile.write(json.dumps(PARTS[self.path]).encode())
        else:
            self.send_response(404)
            self.end_headers()
    def log_message(self, *args):
        pass

if __name__ == "__main__":
    HTTPServer(("127.0.0.1", 18081), H).serve_forever()
PY

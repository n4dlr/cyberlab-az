#!/bin/bash
set -eu
mkdir -p /lab/fixtures
cat <<'PY' > /lab/fixtures/mini_http.py
from http.server import BaseHTTPRequestHandler, HTTPServer

class Handler(BaseHTTPRequestHandler):
    def do_GET(self):
        if self.path == "/vault" and self.headers.get("X-CyberLab-Access") == "Allow-M02":
            self.send_response(200)
            self.send_header("Content-Type", "text/plain")
            self.end_headers()
            self.wfile.write(b"CYBERLAB-HTTP-HEADER-2026\n")
        else:
            self.send_response(403)
            self.send_header("X-Hint-Header", "Send X-CyberLab-Access: Allow-M02 to /vault")
            self.end_headers()
            self.wfile.write(b"Forbidden\n")
    def log_message(self, *args):
        pass

if __name__ == "__main__":
    HTTPServer(("127.0.0.1", 18080), Handler).serve_forever()
PY

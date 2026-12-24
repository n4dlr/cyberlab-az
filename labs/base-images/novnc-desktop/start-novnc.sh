#!/usr/bin/env bash
set -euo pipefail

export DISPLAY=:1
Xvfb :1 -screen 0 1280x720x24 -nolisten tcp &
sleep 1
openbox &
x11vnc -display :1 -nopw -forever -shared -localhost -rfbport 5900 -quiet &
exec websockify --web=/usr/share/novnc/ 6080 127.0.0.1:5900

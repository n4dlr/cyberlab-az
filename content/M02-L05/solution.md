# M02-L05 İstinad Həll (Solution)

```bash
nc -l -p 4455 > /workspace/nc_echo.txt &
NPID=$!
sleep 0.3
printf "NC_OK\n" | nc -w 2 127.0.0.1 4455
wait $NPID || true

python3 - <<'PY'
import re, subprocess
from pathlib import Path
hex_chunks = subprocess.check_output(
    ["tshark", "-r", "/lab/fixtures/tcp_stream.pcap", "-Y", "tcp.len > 0", "-T", "fields", "-e", "tcp.payload"],
    text=True,
).splitlines()
stream_text = b"".join(bytes.fromhex(h.strip()) for h in hex_chunks if h.strip()).decode("utf-8")
flag = re.search(r"CYBERLAB-[A-Z0-9-]+", stream_text).group(0)
Path("/workspace/tcp_flag.txt").write_text(flag + "\n", encoding="utf-8")
PY
python3 /lab/verify.py
```

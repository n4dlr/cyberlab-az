# M02-L07 İstinad Həll (Solution)

```bash
python3 /lab/fixtures/mini_http.py &
SPID=$!
sleep 0.4
curl -s -H "X-CyberLab-Access: Allow-M02" http://127.0.0.1:18080/vault > /workspace/http_flag.txt
kill $SPID || true
python3 /lab/verify.py
```

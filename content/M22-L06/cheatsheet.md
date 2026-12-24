# M22-L06: Wi-Fi — Cheat Sheet

| Əmr / Addım | Təyinat |
|---|---|
| `ls -la /lab/fixtures` | Lab fayllarını yoxla |
| `jq -r '.[] | select(.protocol=="WEP" or .protocol=="WPA2-PSK-weak") | .ssid' /lab/fixtures/wifi_audit.json` | Əsas yoxlama əmri |
| `cat /lab/workspace/answer.txt` | Nəticəni təsdiqlə |

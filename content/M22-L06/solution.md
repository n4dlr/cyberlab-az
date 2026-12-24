# M22-L06: Wi-Fi — Rəsmi Həll İzahı

```bash
jq -r '.[] | select(.protocol=="WEP" or .protocol=="WPA2-PSK-weak") | .ssid' /lab/fixtures/wifi_audit.json > /lab/workspace/answer.txt
```

Gözlənilən nəticə (`/lab/workspace/answer.txt`): `Guest_Legacy_Lab`

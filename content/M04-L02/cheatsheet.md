# M04-L02 Cheat Sheet — Python

| Modul / Nümunə | Məqsəd |
|---|---|
| `python3 -m venv .venv` | İzolyasiyalı virtual mühit |
| `with open(p, encoding='utf-8') as f:` | Təhlükəsiz fayl oxuma |
| `s.settimeout(0.5); s.connect_ex((ip, port))` | TCP port yoxlayıcı |
| `requests.get(url, timeout=3, verify=True)` | Təhlükəsiz HTTP sorğusu |
| `subprocess.run(["ls", "-l"], shell=False)` | Command injection-sız icra |
| `yaml.safe_load()` / `json.loads()` | Təhlükəsiz parsing (`pickle` YOX!) |

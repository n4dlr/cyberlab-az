---
code: M04-L02
slug: m04-l02-python
title: "Python"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M04
module_slug: programming-and-web
module_title: "Proqramlaşdırma və veb"
module_position: 5
phase: 2
difficulty: 2
est_minutes: 55
version: 1
status: published
prerequisites:
  - M04-L01
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

**Python** kibertəhlükəsizlikdə ən çox istifadə olunan proqramlaşdırma dilidir: sürətli log parserlər, şəbəkə port yoxlayıcıları (`socket`), API avtomatlaşdırması (`requests`), exploit/PoC skriptləri və SIEM əlavələri Python ilə yazılır. Eyni zamanda təhlükəsiz kod yazmaq üçün `venv` izolyasiyasını, `try/except` xəta idarəsini və təhlükəli funksiyalardan (`eval`, `pickle`, `shell=True`) qaçmağı bilməlisiniz.

### Gündəlik həyatdan bənzətmə (Analogy)

**`venv` (Virtual Environment):** Hər aşpazın öz ayrıca ədviyyat rəfinin olmasıdır — bir layihədə `requests==2.32` işlədərkən digər layihənin və ya sistemin paketlərini qarışdırmırsınız.

### Python Alət Axını Diaqramı

```text
[venv (.venv/bin/python)]
   ├── Fayl/Log Oxuma (pathlib.Path + json)
   ├── Şəbəkə Port Skan (socket.create_connection + timeout)
   └── API Sorğuları (requests.get/post + verify=True + timeout)
```

<!-- section:subtopic-types -->
## 1. Məlumat Tipləri (`int`, `str`, `bytes`, `list`, `dict`)

Kriptoqrafiya və şəbəkədə `str` (mətn) ilə `bytes` (`b"..."`) fərqi kritikdir: soketlər və hash funksiyaları `bytes` qəbul edir (`.encode("utf-8")` / `.decode("utf-8")`).

<!-- section:subtopic-functions -->
## 2. Funksiyalar və Type Hints

```python
def is_port_open(host: str, port: int, timeout: float = 0.5) -> bool:
    ...
```

<!-- section:subtopic-files -->
## 3. Fayl İdarəetməsi (`pathlib` & `with open`)

`with` kontekst meneceri faylın xəta baş versə belə avtomatik bağlanmasını təmin edir (`encoding="utf-8"`).

<!-- section:subtopic-socket -->
## 4. `socket` (TCP Port Yoxlayıcı)

```python
import socket

with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
    s.settimeout(0.5)
    open_ok = (s.connect_ex(("127.0.0.1", 18081)) == 0)
```
- `settimeout(0.5)`: Bağlantı asılı qalmasın deyə 0.5 saniyəlik limit qoyur.
- `connect_ex`: Xəta atmaq əvəzinə `0` (açıq) və ya OS error kodu qaytarır.

<!-- section:subtopic-requests -->
## 5. `requests` (HTTP/API Klienti)

```python
import requests

resp = requests.get("http://127.0.0.1:18081/api/flag", headers={"X-Api-Key": "demo"}, timeout=3)
resp.raise_for_status()
```
- `timeout=3`: Həmişə timeout təyin edin (DoS asılılığından qoruyur).
- `verify=True` (default): TLS sertifikat doğrulamasını heç vaxt production kodda söndürməyin!

<!-- section:subtopic-exceptions -->
## 6. Xəta Emalı (`try / except`)

Geniş `except:` əvəzinə konkret istisnaları (`TimeoutError`, `OSError`, `ValueError`) tutun.

<!-- section:subtopic-venv -->
## 7. `venv` (Virtual Mühit)

```bash
python3 -m venv /tmp/myenv && /tmp/myenv/bin/python -V
```
- Sistem Python-unu çirkləndirmədən təcrid olunmuş paket quraşdırması yaradır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`TypeError: Strings must be encoded before hashing`:** `hashlib.sha256(s.encode("utf-8"))` kimi `bytes` ötürün.
2. **Skript sonsuz gözləyir:** `socket.settimeout(...)` və `requests.get(..., timeout=...)` unudulub.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** `subprocess.run(cmd, shell=True)` ilə Command Injection, `pickle.loads()` ilə Arbitrary Code Execution, `yaml.load()` (FullLoader-siz) ilə Deserialization RCE, `requests.get(..., verify=False)` ilə MitM.
- **Aşkarlama (Blue Team):** Python kodlarında `bandit` SAST aləti ilə `shell=True`, `pickle`, `eval`, `verify=False` axtarışı.
- **Müdafiə (Hardening):** `subprocess.run(["cmd", arg], shell=False)`, `yaml.safe_load`, `json`, `verify=True`, `venv` + pinned requirements (`pip-audit`).

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/mini_api.py` servisini işə salın, Python ilə `socket` port yoxlaması və `/lab/fixtures/app.log` log parseri yazın.
- **CTF:** Lokal API-dən pagination/token ilə flagı toplayan Python skripti yazıb `/workspace/py_report.json` yaradın və `verify.py` icra edin.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Python-da `bytes` vs `str`, `with`, `socket`, `requests` (həmişə `timeout` və `verify=True`), `try/except` və `venv` əsasdır.
- **Rəsmi mənbələr:** Python Standard Library (`socket`, `pathlib`, `venv`), Requests Documentation, PyCQA Bandit.
- **Yoxlanma tarixi:** `2026-12-24`

# M04-L06 Cheat Sheet — C və yaddaş

| Əmr / Anlayış | İzah |
|---|---|
| `gcc -g -O0 -Wall src.c -o bin` | Debug simvollu kompilyasiya |
| `gdb -batch -ex "b func" -ex "r" -ex "p var" ./bin` | Skriptləşdirilmiş `gdb` |
| `x/s <addr>` / `x/16gx $rsp` | Yaddaşı string / 64-bit hex kimi oxu |
| `snprintf` / `fgets` | Sərhəd-yoxlayan təhlükəsiz C funksiyaları |
| **Canary + NX + ASLR/PIE + RELRO** | Əsas binar exploit mitigasiyaları |

# M04-L07 Cheat Sheet — Assembly əsasları

| Alət / Registr | İzah |
|---|---|
| `objdump -d -M intel <bin>` | Intel sintaksisi ilə disassemble |
| `readelf -h -S <bin>` | ELF başlığı və bölmələri (`.text`, `.rodata`) |
| `RDI, RSI, RDX, RCX, R8, R9` | İlk 6 funksiya arqumenti (x86_64 Linux) |
| `RAX` / `RIP` / `RSP` | Qayıdış dəyəri / İcra göstəricisi / Stack top |
| `cmp a, b` + `je` / `jne` | Müqayisə və bərabərliyə görə keçid |

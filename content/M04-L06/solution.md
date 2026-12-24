# M04-L06 İstinad Həll (Solution)

```bash
gcc -g -O0 /lab/fixtures/debug_target.c -o /workspace/debug_target
gdb -batch \
  -ex "file /workspace/debug_target" \
  -ex "break check_vault" \
  -ex "run" \
  -ex "next 3" \
  -ex "print/x secret_num" \
  -ex "print vault_flag"

cat <<'JSON' > /workspace/c_mem_report.json
{
  "secret_hex": "0x1337cafe",
  "flag": "CYBERLAB-C-GDB-MEM-2026"
}
JSON
python3 /lab/verify.py
```

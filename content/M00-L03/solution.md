# M00-L03 İstinad Həll (Solution)

```bash
qemu-img create -f raw /workspace/boot_lab.img 16M
printf "label: gpt\nsize=2M, type=uefi\n" | sfdisk /workspace/boot_lab.img
cat <<'JSON' > /workspace/boot_audit.json
{
  "stages": ["firmware", "bootloader", "kernel", "init"],
  "init_pid": 1
}
JSON
python3 /lab/verify.py
```

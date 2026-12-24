# M00-L04 İstinad Həll (Solution)

```bash
qemu-img create -f qcow2 /workspace/vm_base.qcow2 2G
qemu-img create -f qcow2 -b /workspace/vm_base.qcow2 -F qcow2 /workspace/vm_overlay.qcow2
cat <<'JSON' > /workspace/vm_lab.json
{
  "network_mode": "isolated_internal",
  "internet_access": false,
  "mem_limit_mb": 256
}
JSON
python3 /lab/verify.py
```

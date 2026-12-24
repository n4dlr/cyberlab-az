# M00-L04 Cheat Sheet — Virtualizasiya

| Əməliyyat | Əmr | İzah |
|---|---|---|
| VT-x / AMD-V yoxla | `grep -E 'vmx\|svm' /proc/cpuinfo` | Aparat virtualizasiyası |
| KVM modulu | `ls -l /dev/kvm` | Type 1 Linux KVM cihazı |
| Base qcow2 yarat | `qemu-img create -f qcow2 base.qcow2 2G` | Dinamik ölçülü disk |
| Overlay yarat | `qemu-img create -f qcow2 -b base.qcow2 -F qcow2 ov.qcow2` | Snapshot/Backing zənciri |
| Zənciri yoxla | `qemu-img info --backing-chain ov.qcow2` | Disk asılılıqları |
| Şəbəkə yoxla | `ip -br addr show && ip route show` | İnterfeys və marşrut |

## Təhlükəsizlik Yaddaşı
- Lab VM-lər üçün **Internal/Isolated** şəbəkə istifadə et; **Bridge** və `host` network qadağandır.
- Həmişə `-F qcow2` ilə backing formatını açıq göstər.

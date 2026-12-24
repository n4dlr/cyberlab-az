# M00-L03 Cheat Sheet — Boot prosesi və firmware

| Mərhələ | Əsas komponent | Yoxlama əmri |
|---|---|---|
| Firmware (BIOS/UEFI) | POST, `/sys/firmware/efi` | `test -d /sys/firmware/efi && echo UEFI \|\| echo BIOS` |
| Secure Boot | PK, KEK, db, dbx | `mokutil --sb-state` |
| Disk bölmə cədvəli | MBR (`0x55AA`) / GPT (`EFI PART`) | `sfdisk -l disk.img`, `xxd -s 510 -l 2 disk.img` |
| Bootloader | GRUB2, `vmlinuz`, `initramfs` | `cat /proc/cmdline` |
| Sistem başlanğıcı | `init` / `systemd` (PID 1) | `ps -p 1 -o pid,ppid,comm` |
| QEMU boot sınağı | `qemu-system-x86_64`, `qemu-img` | `qemu-img create -f raw disk.img 16M` |

## Hücum və Müdafiə
- **Risk:** GRUB `init=/bin/sh` müdaxiləsi, köhnə imzalı bootloader (`dbx` çatışmazlığı), Evil Maid.
- **Müdafiə:** UEFI parolu + Secure Boot + `dbx` yeniləməsi + GRUB parolu + LUKS2/TPM2.

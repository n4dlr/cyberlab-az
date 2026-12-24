"""VM/KVM/QEMU runtime driver və host qabiliyyət yoxlayıcısı (Bölmə 6 təhlükəsizlik tələbləri ilə)."""

from __future__ import annotations

import os
import shutil
from pathlib import Path
from typing import Any


def detect_vm_capabilities() -> dict[str, Any]:
    """Hostda KVM/QEMU/Vagrant/libvirt qabiliyyətlərini təhlükəsiz şəkildə yoxlayır."""
    kvm_path = Path("/dev/kvm")
    return {
        "kvm_available": kvm_path.exists() and os.access(kvm_path, os.R_OK | os.W_OK),
        "kvm_device_present": kvm_path.exists(),
        "qemu_binary": shutil.which("qemu-system-x86_64"),
        "virsh_binary": shutil.which("virsh"),
        "vagrant_binary": shutil.which("vagrant"),
        "network_isolation": "user_mode_restrict_on",
    }


def build_safe_qemu_command(
    *,
    disk_image: str,
    ram_mb: int = 512,
    vcpus: int = 1,
    vnc_display: int | None = None,
) -> list[str]:
    """İnternetsiz (restrict=on) və allowlist limitli QEMU komanda siyahısı qaytarır.

    Heç vaxt istifadəçi girişini shell sətrinə birləşdirmir (list argv).
    """
    if not (256 <= ram_mb <= 4096):
        raise ValueError("RAM limiti 256-4096 MiB aralığında olmalıdır.")
    if not (1 <= vcpus <= 4):
        raise ValueError("vCPU sayı 1-4 aralığında olmalıdır.")

    cmd = [
        "qemu-system-x86_64",
        "-m", str(ram_mb),
        "-smp", str(vcpus),
        "-drive", f"file={disk_image},format=qcow2,if=virtio,snapshot=on",
        "-netdev", "user,id=net0,restrict=on",
        "-device", "virtio-net-pci,netdev=net0",
        "-nographic",
    ]
    if Path("/dev/kvm").exists() and os.access("/dev/kvm", os.R_OK | os.W_OK):
        cmd.extend(["-enable-kvm", "-cpu", "host"])
    if vnc_display is not None:
        cmd.remove("-nographic")
        cmd.extend(["-display", f"vnc=127.0.0.1:{vnc_display}"])
    return cmd

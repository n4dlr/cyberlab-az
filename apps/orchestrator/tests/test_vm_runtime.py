"""VM/KVM/QEMU runtime driver unit testləri."""

from app.vm_runtime import build_safe_qemu_command, detect_vm_capabilities
import pytest


def test_detect_vm_capabilities_shape() -> None:
    caps = detect_vm_capabilities()
    assert "kvm_available" in caps
    assert "qemu_binary" in caps
    assert caps["network_isolation"] == "user_mode_restrict_on"


def test_build_safe_qemu_command_enforces_isolation() -> None:
    cmd = build_safe_qemu_command(disk_image="/tmp/test.qcow2", ram_mb=512, vcpus=2)
    assert "qemu-system-x86_64" == cmd[0]
    assert "user,id=net0,restrict=on" in cmd
    assert any("snapshot=on" in part for part in cmd)


def test_build_safe_qemu_command_rejects_excessive_limits() -> None:
    with pytest.raises(ValueError):
        build_safe_qemu_command(disk_image="/tmp/test.qcow2", ram_mb=16384)
    with pytest.raises(ValueError):
        build_safe_qemu_command(disk_image="/tmp/test.qcow2", vcpus=16)


def test_metrics_endpoint() -> None:
    from fastapi.testclient import TestClient
    from app.main import app

    client = TestClient(app)
    r = client.get("/metrics")
    assert r.status_code == 200
    assert "cyberlab_orchestrator_up 1" in r.text
    assert "cyberlab_allowed_images_total" in r.text

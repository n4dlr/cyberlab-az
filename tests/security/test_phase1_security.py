"""Bölmə 6 təhlükəsizlik tələbləri və M00 Docker lab qəbul testləri."""

from pathlib import Path
import subprocess
import yaml

ROOT = Path(__file__).resolve().parents[2]


def test_compose_security_constraints() -> None:
    compose = yaml.safe_load((ROOT / "docker-compose.yml").read_text(encoding="utf-8"))
    services = compose["services"]

    # Nginx yalnız 127.0.0.1 üzərindən dinləməlidir
    nginx_ports = services["nginx"]["ports"]
    assert all(str(p).startswith("127.0.0.1:") for p in nginx_ports), nginx_ports

    # Heç bir servis privileged, host network/pid almamalıdır; docker.sock yalnız docker-socket-proxy-də olmalıdır
    for name, svc in services.items():
        assert not svc.get("privileged", False), f"{name} privileged ola bilməz"
        assert svc.get("network_mode") != "host", f"{name} host network ola bilməz"
        assert svc.get("pid") != "host", f"{name} host PID ola bilməz"
        for vol in svc.get("volumes", []):
            if name != "docker-socket-proxy":
                assert "docker.sock" not in str(vol), f"{name} docker.sock mount edə bilməz"

    # Docker socket proxy yalnız daxili docker_proxy_net şəbəkəsində olmalı və PRIVILEGED=0 olmalıdır
    proxy_env = services["docker-socket-proxy"]["environment"]
    assert proxy_env["PRIVILEGED"] == 0
    assert compose["networks"]["docker_proxy_net"].get("internal") is True


def test_m00_lab_yaml_allowlist_and_non_root_dockerfile() -> None:
    dockerfile_text = (ROOT / "labs/base-images/m00-base/Dockerfile").read_text(encoding="utf-8")
    assert "USER student" in dockerfile_text

    for code in ["M00-L01", "M00-L02", "M00-L03", "M00-L04"]:
        lab = yaml.safe_load((ROOT / "content" / code / "lab.yaml").read_text(encoding="utf-8"))
        assert lab["network_profile"] == "isolated_internal"
        assert float(lab["cpu_limit"]) <= 2.0
        assert int(lab["mem_limit"]) <= 1024
        assert int(lab["ttl_minutes"]) == 60
        assert lab["challenge"]["flag_mode"] == "dynamic_hmac"


def test_m00_labs_isolated_docker_lifecycle_and_verify() -> None:
    image = "cyberlab/m00-base:latest"
    subprocess.run(
        ["docker", "build", "-t", image, str(ROOT / "labs/base-images/m00-base")],
        check=True,
    )

    solutions = {
        "M00-L01": (
            "python3 - <<'PY'\n"
            "import json, os, subprocess\n"
            "from pathlib import Path\n"
            "mem_kb = int([l for l in Path('/proc/meminfo').read_text().splitlines() if l.startswith('MemTotal:')][0].split()[1])\n"
            "fs_type = subprocess.check_output(['df', '-PT', '/'], text=True).splitlines()[1].split()[1]\n"
            "Path('/workspace/report.json').write_text(json.dumps({'cpu_count': os.cpu_count(), 'mem_total_kb': mem_kb, 'root_fs_type': fs_type}))\n"
            "PY\n"
            "python3 /lab/verify.py"
        ),
        "M00-L02": (
            "python3 - <<'PY'\n"
            "import json, struct\n"
            "from pathlib import Path\n"
            "Path('/workspace/conversions.json').write_text(json.dumps({'dec_213_bin': format(213, '08b'), 'hex_cafe_int': int('0xCAFE', 16), 'little_endian_hex': struct.pack('<I', 0x11223344).hex()}))\n"
            "Path('/workspace/decoded.txt').write_text('CYBERLAB-ENCODING-OK-2026')\n"
            "PY\n"
            "python3 /lab/verify.py"
        ),
        "M00-L03": (
            "qemu-img create -f raw /workspace/boot_lab.img 16M >/dev/null && "
            "printf 'label: gpt\\nsize=2M, type=uefi\\n' | sfdisk /workspace/boot_lab.img >/dev/null && "
            "printf '{\"stages\":[\"firmware\",\"bootloader\",\"kernel\",\"init\"],\"init_pid\":1}' > /workspace/boot_audit.json && "
            "python3 /lab/verify.py"
        ),
        "M00-L04": (
            "qemu-img create -f qcow2 /workspace/vm_base.qcow2 2G >/dev/null && "
            "qemu-img create -f qcow2 -b /workspace/vm_base.qcow2 -F qcow2 /workspace/vm_overlay.qcow2 >/dev/null && "
            "printf '{\"network_mode\":\"isolated_internal\",\"internet_access\":false,\"mem_limit_mb\":256}' > /workspace/vm_lab.json && "
            "python3 /lab/verify.py"
        ),
    }

    for code, solve_cmd in solutions.items():
        verify_path = ROOT / "content" / code / "verify.py"
        ctr_name = f"test-{code.lower()}-isolated"
        subprocess.run(["docker", "rm", "-f", ctr_name], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)

        subprocess.run(
            [
                "docker", "run", "-d",
                "--name", ctr_name,
                "--network", "none",
                "--cap-drop", "ALL",
                "--security-opt", "no-new-privileges:true",
                "--cpus", "0.5",
                "--memory", "256m",
                "--pids-limit", "64",
                "-v", f"{verify_path}:/lab/verify.py:ro",
                image,
                "sleep", "120",
            ],
            check=True,
        )
        try:
            empty_res = subprocess.run(
                ["docker", "exec", ctr_name, "python3", "/lab/verify.py"],
                capture_output=True,
                text=True,
            )
            assert empty_res.returncode != 0, f"{code}: Boş həll keçdi!"

            solve_res = subprocess.run(
                ["docker", "exec", ctr_name, "bash", "-c", solve_cmd],
                capture_output=True,
                text=True,
            )
            assert solve_res.returncode == 0, f"{code} həll xətası: {solve_res.stderr} {solve_res.stdout}"

            subprocess.run(["docker", "exec", ctr_name, "bash", "-c", "rm -rf /workspace/*"], check=True)
            reset_res = subprocess.run(
                ["docker", "exec", ctr_name, "python3", "/lab/verify.py"],
                capture_output=True,
                text=True,
            )
            assert reset_res.returncode != 0, f"{code}: Reset sonrası boş vəziyyət keçdi!"
        finally:
            subprocess.run(["docker", "rm", "-f", ctr_name], check=True)

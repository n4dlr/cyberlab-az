"""Docker container creation policy validator (authorization layer before Docker API)."""

from __future__ import annotations

from typing import Any


FORBIDDEN_NETWORK_MODES = {"host", "container"}
FORBIDDEN_NAMESPACES = {"host"}
FORBIDDEN_MOUNT_SUBSTRINGS = ("docker.sock", "/var/run/docker", "/proc/kcore", "/dev/mem")


class DockerPolicyViolation(ValueError):
    """Raised when a container launch spec violates mandatory isolation rules."""


def validate_container_spec(
    spec: dict[str, Any],
    allowed_images: list[str],
    max_cpu_limit: float = 2.0,
    max_mem_limit_mb: int = 1024,
) -> None:
    """Enforces immutable security invariants on every lab container run spec."""
    image = str(spec.get("image", ""))
    if image not in allowed_images:
        raise DockerPolicyViolation(f"Image allowlist xaricindədir: {image}")

    if spec.get("privileged"):
        raise DockerPolicyViolation("privileged konteyner qadağandır.")

    network = str(spec.get("network", ""))
    network_mode = str(spec.get("network_mode", ""))
    if network_mode in FORBIDDEN_NETWORK_MODES or network == "host":
        raise DockerPolicyViolation("host/container şəbəkə rejimi qadağandır.")

    if str(spec.get("pid_mode", "")) in FORBIDDEN_NAMESPACES:
        raise DockerPolicyViolation("host PID namespace qadağandır.")

    if str(spec.get("ipc_mode", "")) in FORBIDDEN_NAMESPACES:
        raise DockerPolicyViolation("host IPC namespace qadağandır.")

    cap_drop = [str(c).upper() for c in (spec.get("cap_drop") or [])]
    if "ALL" not in cap_drop:
        raise DockerPolicyViolation("cap_drop=['ALL'] məcburidir.")

    cap_add = spec.get("cap_add") or []
    if cap_add:
        raise DockerPolicyViolation(f"Əlavə capability icazəsi qadağandır: {cap_add}")

    security_opt = [str(o) for o in (spec.get("security_opt") or [])]
    if "no-new-privileges:true" not in security_opt:
        raise DockerPolicyViolation("no-new-privileges:true məcburidir.")

    volumes = spec.get("volumes") or {}
    if isinstance(volumes, dict):
        for host_path in volumes:
            if any(bad in str(host_path) for bad in FORBIDDEN_MOUNT_SUBSTRINGS):
                raise DockerPolicyViolation(f"Təhlükəli mount qadağandır: {host_path}")
    elif isinstance(volumes, (list, tuple)):
        for entry in volumes:
            if any(bad in str(entry) for bad in FORBIDDEN_MOUNT_SUBSTRINGS):
                raise DockerPolicyViolation(f"Təhlükəli mount qadağandır: {entry}")

    nano_cpus = int(spec.get("nano_cpus") or 0)
    max_nano = int(max_cpu_limit * 1_000_000_000)
    if nano_cpus <= 0 or nano_cpus > max_nano:
        raise DockerPolicyViolation(f"CPU limiti etibarsızdır: {nano_cpus}")

    mem_limit = str(spec.get("mem_limit") or "").lower().rstrip("m")
    if not mem_limit.isdigit():
        raise DockerPolicyViolation(f"RAM limiti formatı etibarsızdır: {spec.get('mem_limit')}")
    mem_mb = int(mem_limit)
    if mem_mb < 64 or mem_mb > max_mem_limit_mb:
        raise DockerPolicyViolation(f"RAM limiti icazə verilən həddi aşır: {mem_mb}m")

    pids_limit = int(spec.get("pids_limit") or 0)
    if pids_limit <= 0 or pids_limit > 256:
        raise DockerPolicyViolation(f"PID limiti etibarsızdır: {pids_limit}")

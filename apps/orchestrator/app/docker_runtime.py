"""Docker Socket Proxy vasitəsilə izolyasiyalı lab konteynerlərinin idarə olunması."""

from __future__ import annotations

from datetime import datetime, timedelta, timezone
import io
from pathlib import Path
import re
import tarfile
from typing import Any, Protocol

import docker
from docker.errors import APIError, NotFound

from app.config import Settings

LESSON_CODE_RE = re.compile(r"^M\d{2}-L\d{2}$")


class RuntimeDriver(Protocol):
    def start_instance(
        self,
        instance_id: int,
        user_id: int,
        lesson_code: str,
        image: str,
        cpu_limit: float,
        mem_limit_mb: int,
        ttl_minutes: int,
        read_only_rootfs: bool = False,
    ) -> dict[str, Any]: ...

    def stop_instance(self, container_ref: str, network_ref: str | None) -> None: ...

    def reset_instance(
        self,
        instance_id: int,
        user_id: int,
        lesson_code: str,
        image: str,
        cpu_limit: float,
        mem_limit_mb: int,
        ttl_minutes: int,
        old_container_ref: str | None,
        old_network_ref: str | None,
        read_only_rootfs: bool = False,
    ) -> dict[str, Any]: ...

    def verify_instance(self, container_ref: str) -> dict[str, Any]: ...

    def reap_orphans(self, active_instance_ids: set[int]) -> dict[str, Any]: ...

    def open_exec_socket(self, container_ref: str) -> tuple[str, Any]: ...

    def resize_exec(self, exec_id: str, cols: int, rows: int) -> None: ...


class DockerLabDriver:
    """Bölmə 6 təhlükəsizlik tələblərini sərt şəkildə tətbiq edən Docker driveri."""

    def __init__(self, settings: Settings, client: docker.DockerClient | None = None) -> None:
        self.settings = settings
        self._client = client

    @property
    def client(self) -> docker.DockerClient:
        if self._client is None:
            self._client = docker.DockerClient(base_url=self.settings.docker_host, timeout=15)
        return self._client

    def _build_lab_tar(self, lesson_code: str) -> bytes | None:
        if not LESSON_CODE_RE.match(lesson_code):
            raise ValueError("Etibarsız dərs kodu (Invalid lesson code)")

        lesson_dir = Path(self.settings.content_path) / lesson_code
        if not lesson_dir.is_dir():
            return None

        buf = io.BytesIO()
        with tarfile.open(fileobj=buf, mode="w") as tar:
            verify_file = lesson_dir / "verify.py"
            if verify_file.is_file():
                tar.add(verify_file, arcname="verify.py")

            fixtures_dir = lesson_dir / "fixtures"
            if fixtures_dir.is_dir():
                for item in fixtures_dir.rglob("*"):
                    if item.is_file():
                        rel = item.relative_to(fixtures_dir)
                        tar.add(item, arcname=f"fixtures/{rel}")

            setup_script = lesson_dir / "lab_setup.sh"
            if setup_script.is_file():
                tar.add(setup_script, arcname="lab_setup.sh")

        buf.seek(0)
        return buf.getvalue()

    def _ensure_isolated_network(self, instance_id: int) -> str:
        net_name = f"cyberlab_net_{instance_id}"
        try:
            existing = self.client.networks.get(net_name)
            return existing.id
        except NotFound:
            net = self.client.networks.create(
                name=net_name,
                driver="bridge",
                internal=True,
                options={"com.docker.network.bridge.enable_icc": "false"},
                labels={
                    "cyberlab.managed": "true",
                    "cyberlab.instance_id": str(instance_id),
                },
            )
            return net.id

    def start_instance(
        self,
        instance_id: int,
        user_id: int,
        lesson_code: str,
        image: str,
        cpu_limit: float,
        mem_limit_mb: int,
        ttl_minutes: int,
        read_only_rootfs: bool = False,
    ) -> dict[str, Any]:
        net_name = f"cyberlab_net_{instance_id}"
        network_ref = self._ensure_isolated_network(instance_id)
        ctr_name = f"cyberlab-inst-{instance_id}"

        try:
            old = self.client.containers.get(ctr_name)
            old.remove(force=True, v=True)
        except NotFound:
            pass

        expires_at = datetime.now(timezone.utc) + timedelta(minutes=ttl_minutes)
        tmpfs_mounts: dict[str, str] = {"/tmp": "rw,nosuid,size=64m"}
        if read_only_rootfs:
            tmpfs_mounts["/workspace"] = "rw,nosuid,size=128m"

        container = self.client.containers.run(
            image=image,
            name=ctr_name,
            detach=True,
            network=net_name,
            cap_drop=["ALL"],
            security_opt=["no-new-privileges:true"],
            nano_cpus=int(cpu_limit * 1_000_000_000),
            mem_limit=f"{mem_limit_mb}m",
            memswap_limit=f"{mem_limit_mb}m",
            pids_limit=64,
            read_only=read_only_rootfs,
            tmpfs=tmpfs_mounts,
            labels={
                "cyberlab.managed": "true",
                "cyberlab.instance_id": str(instance_id),
                "cyberlab.user_id": str(user_id),
                "cyberlab.lesson_code": lesson_code,
                "cyberlab.expires_at": expires_at.isoformat(),
            },
        )

        tar_bytes = self._build_lab_tar(lesson_code)
        if tar_bytes:
            container.put_archive("/lab", tar_bytes)
            lesson_dir = Path(self.settings.content_path) / lesson_code
            if (lesson_dir / "lab_setup.sh").is_file():
                container.exec_run(["bash", "/lab/lab_setup.sh"], user="root")

        return {
            "container_ref": container.id,
            "network_ref": network_ref,
            "status": "running",
            "expires_at": expires_at.isoformat(),
        }

    def stop_instance(self, container_ref: str | None, network_ref: str | None) -> None:
        if container_ref:
            try:
                container = self.client.containers.get(container_ref)
                container.remove(force=True, v=True)
            except NotFound:
                pass
            except APIError:
                pass

        if network_ref:
            try:
                net = self.client.networks.get(network_ref)
                net.remove()
            except NotFound:
                pass
            except APIError:
                pass

    def reset_instance(
        self,
        instance_id: int,
        user_id: int,
        lesson_code: str,
        image: str,
        cpu_limit: float,
        mem_limit_mb: int,
        ttl_minutes: int,
        old_container_ref: str | None,
        old_network_ref: str | None,
        read_only_rootfs: bool = False,
    ) -> dict[str, Any]:
        self.stop_instance(old_container_ref, old_network_ref)
        return self.start_instance(
            instance_id=instance_id,
            user_id=user_id,
            lesson_code=lesson_code,
            image=image,
            cpu_limit=cpu_limit,
            mem_limit_mb=mem_limit_mb,
            ttl_minutes=ttl_minutes,
            read_only_rootfs=read_only_rootfs,
        )

    def verify_instance(self, container_ref: str) -> dict[str, Any]:
        container = self.client.containers.get(container_ref)
        result = container.exec_run(["python3", "/lab/verify.py"], demux=True)
        stdout_b, stderr_b = result.output if isinstance(result.output, tuple) else (result.output, b"")
        stdout = (stdout_b or b"").decode("utf-8", errors="replace").strip()
        stderr = (stderr_b or b"").decode("utf-8", errors="replace").strip()
        return {
            "passed": result.exit_code == 0,
            "exit_code": int(result.exit_code),
            "stdout": stdout,
            "stderr": stderr,
        }

    def reap_orphans(self, active_instance_ids: set[int]) -> dict[str, Any]:
        removed_containers: list[str] = []
        removed_networks: list[str] = []
        now = datetime.now(timezone.utc)

        for container in self.client.containers.list(all=True, filters={"label": "cyberlab.managed=true"}):
            labels = container.labels or {}
            inst_raw = labels.get("cyberlab.instance_id")
            exp_raw = labels.get("cyberlab.expires_at")
            is_orphan = inst_raw is None or (inst_raw.isdigit() and int(inst_raw) not in active_instance_ids)
            is_expired = False
            if exp_raw:
                try:
                    is_expired = datetime.fromisoformat(exp_raw) <= now
                except ValueError:
                    is_expired = True

            if is_orphan or is_expired:
                removed_containers.append(container.id[:12])
                container.remove(force=True, v=True)

        for net in self.client.networks.list(filters={"label": "cyberlab.managed=true"}):
            labels = net.attrs.get("Labels") or {}
            inst_raw = labels.get("cyberlab.instance_id")
            if inst_raw is None or (inst_raw.isdigit() and int(inst_raw) not in active_instance_ids):
                try:
                    net.remove()
                    removed_networks.append(net.name)
                except APIError:
                    pass

        return {
            "removed_containers": removed_containers,
            "removed_networks": removed_networks,
        }

    def open_exec_socket(self, container_ref: str) -> tuple[str, Any]:
        api = self.client.api
        exec_created = api.exec_create(
            container_ref,
            cmd=["/bin/bash"],
            stdin=True,
            tty=True,
            stdout=True,
            stderr=True,
        )
        exec_id = exec_created["Id"]
        sock = api.exec_start(exec_id, tty=True, socket=True)
        return exec_id, sock

    def resize_exec(self, exec_id: str, cols: int, rows: int) -> None:
        self.client.api.exec_resize(exec_id, height=max(10, min(rows, 200)), width=max(20, min(cols, 400)))

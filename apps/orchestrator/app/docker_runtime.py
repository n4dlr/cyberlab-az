"""Docker Socket Proxy vasitəsilə izolyasiyalı lab konteynerlərinin idarə olunması."""

from __future__ import annotations

from datetime import datetime, timedelta, timezone
import io
import os
from pathlib import Path
import re
import subprocess
import tarfile
import tempfile
from typing import Any, Protocol

import docker
from docker.errors import APIError, NotFound

from app.config import Settings
from app.docker_policy import validate_container_spec

MAX_WORKSPACE_BYTES = 2 * 1024 * 1024  # 2 MiB hard cap for extracted /lab/workspace
LESSON_CODE_RE = re.compile(r"^M\d{2}-L\d{2}$")


def safe_extract_tar(tar_stream: Any, dest_dir: Path, max_bytes: int = MAX_WORKSPACE_BYTES) -> None:
    """Safely extracts a Docker archive stream with size cap, no symlinks, no path traversal."""
    raw = bytearray()
    for chunk in tar_stream:
        raw.extend(chunk)
        if len(raw) > max_bytes:
            raise ValueError("Workspace ölçüsü icazə verilən limiti (2 MiB) aşır.")

    dest_resolved = dest_dir.resolve()
    with tarfile.open(fileobj=io.BytesIO(raw), mode="r:*") as tar:
        total_written = 0
        for member in tar.getmembers():
            # Reject symlinks, hardlinks, FIFOs, and device files
            if member.issym() or member.islnk() or member.isdev():
                raise ValueError(f"Təhlükəli fayl növü aşkarlandı: {member.name}")
            # Reject absolute paths or traversal
            if member.name.startswith("/") or ".." in Path(member.name).parts:
                raise ValueError(f"Path traversal cəhdi bloklandı: {member.name}")
            target = (dest_resolved / member.name).resolve()
            if not str(target).startswith(str(dest_resolved) + os.sep) and target != dest_resolved:
                raise ValueError(f"Target path escaping workspace: {member.name}")
            if member.isdir():
                target.mkdir(parents=True, exist_ok=True)
            elif member.isfile():
                total_written += member.size
                if total_written > max_bytes:
                    raise ValueError("Extracted workspace ölçüsü limiti aşır.")
                target.parent.mkdir(parents=True, exist_ok=True)
                src = tar.extractfile(member)
                if src is not None:
                    with target.open("wb") as out:
                        out.write(src.read(max_bytes + 1))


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

        # CRITICAL (3.2): NEVER copy verify.py or solution.md into the student container!
        buf = io.BytesIO()
        with tarfile.open(fileobj=buf, mode="w") as tar:
            fixtures_dir = lesson_dir / "fixtures"
            if fixtures_dir.is_dir():
                for item in fixtures_dir.rglob("*"):
                    if item.is_file():
                        rel = item.relative_to(fixtures_dir)
                        info = tar.gettarinfo(str(item), arcname=f"fixtures/{rel}")
                        info.mode = 0o444  # Read-only fixtures
                        with item.open("rb") as f:
                            tar.addfile(info, f)

            setup_script = lesson_dir / "lab_setup.sh"
            if setup_script.is_file():
                # Strip root-only chown lines so non-root student setup succeeds under cap_drop=ALL
                raw_setup = setup_script.read_text(encoding="utf-8")
                cleaned = "\n".join(
                    line for line in raw_setup.splitlines()
                    if not line.strip().startswith("chown ")
                ) + "\n"
                data = cleaned.encode("utf-8")
                info = tarfile.TarInfo(name="lab_setup.sh")
                info.size = len(data)
                info.mode = 0o555
                tar.addfile(info, io.BytesIO(data))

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

        run_spec: dict[str, Any] = {
            "image": image,
            "name": ctr_name,
            "detach": True,
            "network": net_name,
            "cap_drop": ["ALL"],
            "security_opt": ["no-new-privileges:true"],
            "nano_cpus": int(cpu_limit * 1_000_000_000),
            "mem_limit": f"{mem_limit_mb}m",
            "memswap_limit": f"{mem_limit_mb}m",
            "pids_limit": 64,
            "read_only": read_only_rootfs,
            "tmpfs": tmpfs_mounts,
            "labels": {
                "cyberlab.managed": "true",
                "cyberlab.instance_id": str(instance_id),
                "cyberlab.user_id": str(user_id),
                "cyberlab.lesson_code": lesson_code,
                "cyberlab.expires_at": expires_at.isoformat(),
            },
        }
        validate_container_spec(
            run_spec,
            allowed_images=self.settings.allowed_images,
            max_cpu_limit=self.settings.max_cpu_limit,
            max_mem_limit_mb=self.settings.max_mem_limit_mb,
        )
        container = self.client.containers.run(**run_spec)

        tar_bytes = self._build_lab_tar(lesson_code)
        if tar_bytes:
            container.put_archive("/lab", tar_bytes)
            lesson_dir = Path(self.settings.content_path) / lesson_code
            if (lesson_dir / "lab_setup.sh").is_file():
                # Run setup as non-root default container user (student) so cap_drop=ALL works!
                res = container.exec_run(["bash", "/lab/lab_setup.sh"], demux=True)
                if res.exit_code != 0:
                    _, err_b = res.output if isinstance(res.output, tuple) else (b"", res.output)
                    err_msg = (err_b or b"").decode("utf-8", errors="replace").strip()
                    self.stop_instance(container.id, network_ref)
                    raise RuntimeError(f"Lab setup failed (exit {res.exit_code}): {err_msg}")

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
        """External verification: extracts student workspace safely (no symlinks/traversal/2MiB cap)
        and executes trusted server-side verify.py in an isolated subprocess outside the container.
        Supports both /lab/workspace (56 labs) and /workspace (35 labs) conventions.
        """
        container = self.client.containers.get(container_ref)
        lesson_code = (container.labels or {}).get("cyberlab.lesson_code", "")
        if not LESSON_CODE_RE.match(lesson_code):
            return {"passed": False, "exit_code": 1, "stdout": "", "stderr": "Etibarsız dərs kodu."}

        lesson_dir = Path(self.settings.content_path) / lesson_code
        verify_src_path = lesson_dir / "verify.py"
        if not verify_src_path.is_file():
            return {"passed": False, "exit_code": 1, "stdout": "", "stderr": "verify.py tapılmadı."}

        with tempfile.TemporaryDirectory(prefix="cyberlab_verify_") as tmp:
            tmp_path = Path(tmp)
            extracted_lab_ws: Path | None = None
            extracted_root_ws: Path | None = None

            for container_ws, sub_name in (("/lab/workspace", "lab_ws"), ("/workspace", "root_ws")):
                sub_dir = tmp_path / sub_name
                sub_dir.mkdir(parents=True, exist_ok=True)
                try:
                    tar_stream, _ = container.get_archive(container_ws)
                    safe_extract_tar(tar_stream, sub_dir)
                    candidate = sub_dir / "workspace"
                    actual = candidate if candidate.is_dir() else sub_dir
                    if sub_name == "lab_ws":
                        extracted_lab_ws = actual
                    else:
                        extracted_root_ws = actual
                except NotFound:
                    continue
                except ValueError as exc:
                    return {"passed": False, "exit_code": 1, "stdout": "", "stderr": f"Workspace təhlükəsizlik xətası: {exc}"}
                except Exception:
                    continue

            if extracted_lab_ws is None and extracted_root_ws is None:
                return {"passed": False, "exit_code": 1, "stdout": "", "stderr": "Workspace qovluğu (/lab/workspace və ya /workspace) tapılmadı."}

            verify_code = verify_src_path.read_text(encoding="utf-8")
            if extracted_lab_ws is not None:
                verify_code = verify_code.replace("/lab/workspace", str(extracted_lab_ws))
            if extracted_root_ws is not None:
                verify_code = verify_code.replace("/workspace", str(extracted_root_ws))
            elif extracted_lab_ws is not None:
                verify_code = verify_code.replace("/workspace", str(extracted_lab_ws))

            fixtures_dir = lesson_dir / "fixtures"
            if fixtures_dir.is_dir():
                verify_code = verify_code.replace("/lab/fixtures", str(fixtures_dir))

            cwd_dir = extracted_lab_ws or extracted_root_ws or tmp_path
            runner_path = tmp_path / "_runner_verify.py"
            runner_path.write_text(verify_code, encoding="utf-8")

            try:
                proc = subprocess.run(
                    ["python3", str(runner_path)],
                    cwd=str(cwd_dir),
                    capture_output=True,
                    text=True,
                    timeout=10,
                )
            except subprocess.TimeoutExpired:
                return {"passed": False, "exit_code": 124, "stdout": "", "stderr": "Yoxlama vaxt limitini (10s) aşdı."}

            return {
                "passed": proc.returncode == 0,
                "exit_code": int(proc.returncode),
                "stdout": (proc.stdout or "").strip(),
                "stderr": (proc.stderr or "").strip(),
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

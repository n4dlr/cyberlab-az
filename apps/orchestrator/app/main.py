"""FastAPI Orchestrator giriş nöqtəsi (Allowlist, Lab Lifecycle, Verify, Reaper, WebSocket Terminal)."""

from __future__ import annotations

import asyncio
import base64
import hashlib
import hmac
import json
import time
from typing import Any

from fastapi import Depends, FastAPI, Header, HTTPException, Query, Response, WebSocket, WebSocketDisconnect, status
from pydantic import BaseModel, Field

from app.config import Settings, get_settings
from app.docker_runtime import DockerLabDriver, RuntimeDriver
from app.vm_runtime import detect_vm_capabilities

app = FastAPI(
    title="CyberLab AZ Orchestrator",
    version="0.2.0",
    description="Docker və VM lab instansiyalarını yalnız allowlist əsasında idarə edən servis.",
)

_runtime_driver: RuntimeDriver | None = None


def get_runtime_driver(settings: Settings = Depends(get_settings)) -> RuntimeDriver:
    global _runtime_driver
    if _runtime_driver is None:
        _runtime_driver = DockerLabDriver(settings=settings)
    return _runtime_driver


def set_runtime_driver_for_tests(driver: RuntimeDriver | None) -> None:
    global _runtime_driver
    _runtime_driver = driver


def verify_service_token(
    x_service_token: str | None = Header(default=None),
    settings: Settings = Depends(get_settings),
) -> None:
    """Web backend ilə daxili servis autentifikasiyası."""
    if not x_service_token or not hmac.compare_digest(x_service_token, settings.service_token):
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Etibarsız servis tokeni (Invalid service token)",
        )


def _enforce_allowlist(
    image: str,
    network_profile: str,
    runtime: str,
    cpu_limit: float,
    mem_limit_mb: int,
    ttl_minutes: int,
    settings: Settings,
) -> None:
    if runtime not in settings.allowed_runtimes:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="İcazə verilməyən runtime (Runtime not in allowlist)",
        )
    if image not in settings.allowed_images:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="İcazə verilməyən Docker obrazı (Image not in allowlist)",
        )
    if network_profile not in settings.allowed_network_profiles:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail="İcazə verilməyən şəbəkə profili (Network profile not in allowlist)",
        )
    if (
        cpu_limit > settings.max_cpu_limit
        or mem_limit_mb > settings.max_mem_limit_mb
        or ttl_minutes > settings.max_ttl_minutes
    ):
        raise HTTPException(
            status_code=status.HTTP_422_UNPROCESSABLE_ENTITY,
            detail="Resurs və ya TTL limiti icazə verilən həddi aşır (Resource limit exceeded)",
        )


def verify_terminal_ticket(ticket: str, instance_id: int, settings: Settings) -> dict[str, Any]:
    """WebSocket terminal bağlantısı üçün birdəfəlik/qısamüddətli HMAC biletini yoxlayır."""
    if "." not in ticket:
        raise ValueError("Bilet formatı yanlışdır")
    payload_b64, sig_hex = ticket.split(".", 1)
    expected_sig = hmac.new(
        settings.terminal_secret.encode("utf-8"),
        payload_b64.encode("utf-8"),
        hashlib.sha256,
    ).hexdigest()
    if not hmac.compare_digest(expected_sig, sig_hex):
        raise ValueError("Bilet imzası etibarsızdır")

    padded = payload_b64 + "=" * (-len(payload_b64) % 4)
    payload = json.loads(base64.urlsafe_b64decode(padded.encode("ascii")).decode("utf-8"))
    if int(payload.get("instance_id", -1)) != instance_id:
        raise ValueError("Bilet bu lab instansiyasına aid deyil")
    if int(payload.get("exp", 0)) < int(time.time()):
        raise ValueError("Biletin müddəti bitib")
    return payload


class AllowlistValidationRequest(BaseModel):
    image: str = Field(..., min_length=3, max_length=128)
    network_profile: str = Field(default="isolated_internal")
    runtime: str = Field(default="docker")
    cpu_limit: float = Field(default=0.5, gt=0.0, le=4.0)
    mem_limit_mb: int = Field(default=256, ge=64, le=4096)
    ttl_minutes: int = Field(default=60, ge=5, le=240)


class StartInstanceRequest(BaseModel):
    instance_id: int = Field(..., ge=1)
    user_id: int = Field(..., ge=1)
    lesson_code: str = Field(..., pattern=r"^M\d{2}-L\d{2}$")
    runtime: str = Field(default="docker")
    image: str = Field(..., min_length=3, max_length=128)
    network_profile: str = Field(default="isolated_internal")
    cpu_limit: float = Field(default=0.5, gt=0.0, le=4.0)
    mem_limit_mb: int = Field(default=256, ge=64, le=4096)
    ttl_minutes: int = Field(default=60, ge=5, le=240)
    read_only_rootfs: bool = Field(default=False)


class StopInstanceRequest(BaseModel):
    container_ref: str | None = None
    network_ref: str | None = None


class ResetInstanceRequest(StartInstanceRequest):
    old_container_ref: str | None = None
    old_network_ref: str | None = None


class VerifyInstanceRequest(BaseModel):
    container_ref: str = Field(..., min_length=6, max_length=128)


class ReapOrphansRequest(BaseModel):
    active_instance_ids: list[int] = Field(default_factory=list)


@app.get("/health")
def health() -> dict[str, str]:
    return {"status": "ok", "service": "orchestrator"}


@app.get("/ready")
def ready(settings: Settings = Depends(get_settings)) -> dict[str, object]:
    return {
        "status": "ready",
        "environment": settings.environment,
        "allowed_images_count": len(settings.allowed_images),
        "allowed_network_profiles": settings.allowed_network_profiles,
    }


@app.post("/v1/allowlist/validate", dependencies=[Depends(verify_service_token)])
def validate_allowlist(
    payload: AllowlistValidationRequest,
    settings: Settings = Depends(get_settings),
) -> dict[str, object]:
    _enforce_allowlist(
        payload.image,
        payload.network_profile,
        payload.runtime,
        payload.cpu_limit,
        payload.mem_limit_mb,
        payload.ttl_minutes,
        settings,
    )
    return {"valid": True, "image": payload.image, "network_profile": payload.network_profile}


@app.post("/v1/instances/start", dependencies=[Depends(verify_service_token)])
def start_instance(
    payload: StartInstanceRequest,
    settings: Settings = Depends(get_settings),
    driver: RuntimeDriver = Depends(get_runtime_driver),
) -> dict[str, Any]:
    _enforce_allowlist(
        payload.image,
        payload.network_profile,
        payload.runtime,
        payload.cpu_limit,
        payload.mem_limit_mb,
        payload.ttl_minutes,
        settings,
    )
    return driver.start_instance(
        instance_id=payload.instance_id,
        user_id=payload.user_id,
        lesson_code=payload.lesson_code,
        image=payload.image,
        cpu_limit=payload.cpu_limit,
        mem_limit_mb=payload.mem_limit_mb,
        ttl_minutes=payload.ttl_minutes,
        read_only_rootfs=payload.read_only_rootfs,
    )


@app.post("/v1/instances/{instance_id}/stop", dependencies=[Depends(verify_service_token)])
def stop_instance(
    instance_id: int,
    payload: StopInstanceRequest,
    driver: RuntimeDriver = Depends(get_runtime_driver),
) -> dict[str, Any]:
    driver.stop_instance(payload.container_ref, payload.network_ref)
    return {"instance_id": instance_id, "status": "stopped"}


@app.post("/v1/instances/{instance_id}/reset", dependencies=[Depends(verify_service_token)])
def reset_instance(
    instance_id: int,
    payload: ResetInstanceRequest,
    settings: Settings = Depends(get_settings),
    driver: RuntimeDriver = Depends(get_runtime_driver),
) -> dict[str, Any]:
    _enforce_allowlist(
        payload.image,
        payload.network_profile,
        payload.runtime,
        payload.cpu_limit,
        payload.mem_limit_mb,
        payload.ttl_minutes,
        settings,
    )
    return driver.reset_instance(
        instance_id=instance_id,
        user_id=payload.user_id,
        lesson_code=payload.lesson_code,
        image=payload.image,
        cpu_limit=payload.cpu_limit,
        mem_limit_mb=payload.mem_limit_mb,
        ttl_minutes=payload.ttl_minutes,
        old_container_ref=payload.old_container_ref,
        old_network_ref=payload.old_network_ref,
        read_only_rootfs=payload.read_only_rootfs,
    )


@app.post("/v1/instances/{instance_id}/verify", dependencies=[Depends(verify_service_token)])
def verify_instance(
    instance_id: int,
    payload: VerifyInstanceRequest,
    driver: RuntimeDriver = Depends(get_runtime_driver),
) -> dict[str, Any]:
    result = driver.verify_instance(payload.container_ref)
    return {"instance_id": instance_id, **result}


@app.post("/v1/reap-orphans", dependencies=[Depends(verify_service_token)])
def reap_orphans(
    payload: ReapOrphansRequest,
    driver: RuntimeDriver = Depends(get_runtime_driver),
) -> dict[str, Any]:
    return driver.reap_orphans(set(payload.active_instance_ids))


@app.get("/metrics")
def metrics(settings: Settings = Depends(get_settings)) -> Response:
    """Prometheus formatında əsas servis və host qabiliyyət metrikləri."""
    vm = detect_vm_capabilities()
    kvm_val = 1 if vm.get("kvm_available") else 0
    lines = [
        "# HELP cyberlab_orchestrator_up Orchestrator service liveness",
        "# TYPE cyberlab_orchestrator_up gauge",
        "cyberlab_orchestrator_up 1",
        "# HELP cyberlab_allowed_images_total Number of allowlisted lab Docker images",
        "# TYPE cyberlab_allowed_images_total gauge",
        f"cyberlab_allowed_images_total {len(settings.allowed_images)}",
        "# HELP cyberlab_kvm_available Whether /dev/kvm is accessible on host",
        "# TYPE cyberlab_kvm_available gauge",
        f"cyberlab_kvm_available {kvm_val}",
    ]
    return Response(content="\n".join(lines) + "\n", media_type="text/plain; version=0.0.4")


@app.get("/v1/capabilities", dependencies=[Depends(verify_service_token)])
def capabilities(settings: Settings = Depends(get_settings)) -> dict[str, Any]:
    """Hostun Docker/VM/KVM və noVNC qabiliyyətlərini qaytarır."""
    return {
        "allowed_images": settings.allowed_images,
        "allowed_runtimes": settings.allowed_runtimes,
        "vm": detect_vm_capabilities(),
        "novnc_image": "cyberlab/novnc-desktop:latest",
    }


_consumed_tickets: dict[str, int] = {}
ALLOWED_WS_ORIGIN_PREFIXES = ("http://127.0.0.1", "http://localhost", "https://127.0.0.1", "https://localhost")


def _consume_ticket_once(ticket: str, exp: int) -> bool:
    """Marks a signed terminal ticket as used. Returns False if already replayed."""
    now = int(time.time())
    # Prune expired entries
    expired = [k for k, v in _consumed_tickets.items() if v < now]
    for k in expired:
        _consumed_tickets.pop(k, None)
    digest = hashlib.sha256(ticket.encode("utf-8")).hexdigest()
    if digest in _consumed_tickets:
        return False
    _consumed_tickets[digest] = exp
    return True


def _origin_allowed(websocket: WebSocket) -> bool:
    origin = websocket.headers.get("origin")
    if not origin:
        return True  # Non-browser API/test client
    return origin.startswith(ALLOWED_WS_ORIGIN_PREFIXES)


@app.websocket("/v1/instances/{instance_id}/terminal")
async def terminal_ws(
    websocket: WebSocket,
    instance_id: int,
    token: str = Query(...),
) -> None:
    if not _origin_allowed(websocket):
        await websocket.close(code=1008)
        return

    settings = get_settings()
    try:
        claims = verify_terminal_ticket(token, instance_id, settings)
    except Exception:
        await websocket.close(code=1008)
        return

    exp = int(claims.get("exp", int(time.time()) + 60))
    if not _consume_ticket_once(token, exp):
        await websocket.close(code=1008)
        return

    container_ref = str(claims.get("container_ref", ""))
    if not container_ref:
        await websocket.close(code=1008)
        return

    driver = get_runtime_driver(settings)
    await websocket.accept()

    try:
        exec_id, sock = await asyncio.to_thread(driver.open_exec_socket, container_ref)
    except Exception as exc:
        await websocket.send_text(f"\r\nTerminal qoşulma xətası: {exc}\r\n")
        await websocket.close(code=1011)
        return

    raw_sock = getattr(sock, "_sock", sock)
    loop = asyncio.get_running_loop()
    stop_event = asyncio.Event()

    async def pump_docker_to_ws() -> None:
        try:
            while not stop_event.is_set():
                data = await loop.run_in_executor(None, raw_sock.recv, 4096)
                if not data:
                    break
                await websocket.send_text(data.decode("utf-8", errors="replace"))
        except Exception:
            pass
        finally:
            stop_event.set()

    reader_task = asyncio.create_task(pump_docker_to_ws())
    try:
        while not stop_event.is_set():
            msg = await websocket.receive_text()
            if msg.startswith("{") and '"type":"resize"' in msg.replace(" ", ""):
                try:
                    resize_cmd = json.loads(msg)
                    if resize_cmd.get("type") == "resize":
                        await asyncio.to_thread(
                            driver.resize_exec,
                            exec_id,
                            int(resize_cmd.get("cols", 80)),
                            int(resize_cmd.get("rows", 24)),
                        )
                        continue
                except Exception:
                    pass
            await loop.run_in_executor(None, raw_sock.sendall, msg.encode("utf-8"))
    except WebSocketDisconnect:
        pass
    finally:
        stop_event.set()
        reader_task.cancel()
        try:
            raw_sock.close()
        except Exception:
            pass

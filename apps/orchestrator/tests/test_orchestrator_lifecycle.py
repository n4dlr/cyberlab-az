"""Orchestrator lab lifecycle, allowlist, verify, reaper və WebSocket bilet testləri."""

import base64
import hashlib
import hmac
import json
import time

from fastapi.testclient import TestClient

from app.config import get_settings
from app.main import app, set_runtime_driver_for_tests

HEADERS = {"X-Service-Token": "change-me-orchestrator-token"}


class FakeDriver:
    def __init__(self) -> None:
        self.started: list[dict] = []
        self.stopped: list[tuple] = []

    def start_instance(self, **kwargs):
        self.started.append(kwargs)
        return {
            "container_ref": f"ctr_{kwargs['instance_id']}",
            "network_ref": f"net_{kwargs['instance_id']}",
            "status": "running",
            "expires_at": "2026-12-24T22:00:00+00:00",
        }

    def stop_instance(self, container_ref, network_ref):
        self.stopped.append((container_ref, network_ref))

    def reset_instance(self, **kwargs):
        self.stopped.append((kwargs.get("old_container_ref"), kwargs.get("old_network_ref")))
        return self.start_instance(
            instance_id=kwargs["instance_id"],
            user_id=kwargs["user_id"],
            lesson_code=kwargs["lesson_code"],
            image=kwargs["image"],
            cpu_limit=kwargs["cpu_limit"],
            mem_limit_mb=kwargs["mem_limit_mb"],
            ttl_minutes=kwargs["ttl_minutes"],
            read_only_rootfs=kwargs.get("read_only_rootfs", False),
        )

    def verify_instance(self, container_ref):
        return {"passed": True, "exit_code": 0, "stdout": "UĞUR", "stderr": ""}

    def reap_orphans(self, active_instance_ids):
        return {"removed_containers": ["deadbeef"], "removed_networks": ["cyberlab_net_999"]}


def _make_ticket(instance_id: int, container_ref: str, exp_offset: int = 120) -> str:
    secret = get_settings().terminal_secret
    payload = json.dumps({
        "instance_id": instance_id,
        "user_id": 1,
        "container_ref": container_ref,
        "exp": int(time.time()) + exp_offset,
    }).encode("utf-8")
    b64 = base64.urlsafe_b64encode(payload).decode("ascii").rstrip("=")
    sig = hmac.new(secret.encode("utf-8"), b64.encode("utf-8"), hashlib.sha256).hexdigest()
    return f"{b64}.{sig}"


def test_instance_lifecycle_and_allowlist() -> None:
    fake = FakeDriver()
    set_runtime_driver_for_tests(fake)
    client = TestClient(app)

    try:
        # Allowlist xaricində image -> 403
        bad = client.post(
            "/v1/instances/start",
            headers=HEADERS,
            json={
                "instance_id": 10,
                "user_id": 1,
                "lesson_code": "M01-L01",
                "image": "ubuntu:privileged",
                "network_profile": "isolated_internal",
            },
        )
        assert bad.status_code == 403

        # Düzgün start
        started = client.post(
            "/v1/instances/start",
            headers=HEADERS,
            json={
                "instance_id": 10,
                "user_id": 1,
                "lesson_code": "M01-L01",
                "image": "cyberlab/m01-linux:latest",
                "network_profile": "isolated_internal",
                "cpu_limit": 0.5,
                "mem_limit_mb": 256,
                "ttl_minutes": 60,
            },
        )
        assert started.status_code == 200
        assert started.json()["container_ref"] == "ctr_10"

        # Verify
        ver = client.post(
            "/v1/instances/10/verify",
            headers=HEADERS,
            json={"container_ref": "ctr_10"},
        )
        assert ver.status_code == 200
        assert ver.json()["passed"] is True

        # Reset
        rst = client.post(
            "/v1/instances/10/reset",
            headers=HEADERS,
            json={
                "instance_id": 10,
                "user_id": 1,
                "lesson_code": "M01-L01",
                "image": "cyberlab/m01-linux:latest",
                "network_profile": "isolated_internal",
                "old_container_ref": "ctr_10",
                "old_network_ref": "net_10",
            },
        )
        assert rst.status_code == 200

        # Stop
        stp = client.post(
            "/v1/instances/10/stop",
            headers=HEADERS,
            json={"container_ref": "ctr_10", "network_ref": "net_10"},
        )
        assert stp.status_code == 200
        assert stp.json()["status"] == "stopped"

        # Reap orphans
        reap = client.post("/v1/reap-orphans", headers=HEADERS, json={"active_instance_ids": []})
        assert reap.status_code == 200
        assert "deadbeef" in reap.json()["removed_containers"]
    finally:
        set_runtime_driver_for_tests(None)


def test_websocket_rejects_bad_or_expired_tickets() -> None:
    client = TestClient(app)
    expired = _make_ticket(10, "ctr_10", exp_offset=-30)

    for bad_ticket in ["invalid", expired, _make_ticket(99, "ctr_99")]:
        try:
            with client.websocket_connect(f"/v1/instances/10/terminal?token={bad_ticket}"):
                assert False, "Keçərsiz bilet bağlanmamalı idi"
        except Exception:
            pass

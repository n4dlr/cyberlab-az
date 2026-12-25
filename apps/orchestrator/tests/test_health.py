from fastapi.testclient import TestClient

from app.config import get_settings
from app.main import app

client = TestClient(app)


def _headers() -> dict[str, str]:
    return {"X-Service-Token": get_settings().service_token}


def test_health_endpoint() -> None:
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json() == {"status": "ok", "service": "orchestrator"}


def test_ready_endpoint() -> None:
    response = client.get("/ready")
    assert response.status_code == 200
    body = response.json()
    assert body["status"] == "ready"
    assert "isolated_internal" in body["allowed_network_profiles"]


def test_allowlist_requires_service_token() -> None:
    response = client.post(
        "/v1/allowlist/validate",
        json={"image": "cyberlab/m00-base:latest", "network_profile": "isolated_internal"},
    )
    assert response.status_code == 401


def test_allowlist_rejects_unapproved_image() -> None:
    response = client.post(
        "/v1/allowlist/validate",
        headers=_headers(),
        json={"image": "evil/privileged:latest", "network_profile": "isolated_internal"},
    )
    assert response.status_code == 403


def test_allowlist_accepts_approved_image() -> None:
    response = client.post(
        "/v1/allowlist/validate",
        headers=_headers(),
        json={
            "image": "cyberlab/m00-base:latest",
            "network_profile": "isolated_internal",
            "cpu_limit": 0.5,
            "mem_limit_mb": 256,
        },
    )
    assert response.status_code == 200
    assert response.json()["valid"] is True

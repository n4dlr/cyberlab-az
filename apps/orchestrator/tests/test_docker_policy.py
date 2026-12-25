"""Tests for DockerPolicyViolation enforcement and secret validation."""

from __future__ import annotations

import pytest

from app.config import Settings, validate_runtime_secrets
from app.docker_policy import DockerPolicyViolation, validate_container_spec

ALLOWED = ["cyberlab/m00-base:latest"]


def _valid_spec() -> dict:
    return {
        "image": "cyberlab/m00-base:latest",
        "network": "cyberlab_net_1",
        "cap_drop": ["ALL"],
        "security_opt": ["no-new-privileges:true"],
        "nano_cpus": 500_000_000,
        "mem_limit": "256m",
        "pids_limit": 64,
    }


def test_valid_container_spec_passes() -> None:
    validate_container_spec(_valid_spec(), ALLOWED)


@pytest.mark.parametrize(
    "mutation",
    [
        {"image": "ubuntu:latest"},
        {"privileged": True},
        {"network": "host"},
        {"network_mode": "host"},
        {"pid_mode": "host"},
        {"cap_drop": []},
        {"cap_add": ["SYS_ADMIN"]},
        {"security_opt": []},
        {"volumes": {"/var/run/docker.sock": {"bind": "/var/run/docker.sock", "mode": "ro"}}},
        {"nano_cpus": 5_000_000_000},
        {"mem_limit": "4096m"},
        {"pids_limit": 0},
    ],
)
def test_unsafe_container_spec_rejected(mutation: dict) -> None:
    spec = _valid_spec()
    spec.update(mutation)
    with pytest.raises(DockerPolicyViolation):
        validate_container_spec(spec, ALLOWED)


def test_production_rejects_weak_secrets() -> None:
    cfg = Settings(
        environment="production",
        service_token="change-me-orchestrator-token",
        terminal_secret="change-me-terminal-secret",
    )
    with pytest.raises(ValueError):
        validate_runtime_secrets(cfg)


def test_production_accepts_strong_secrets() -> None:
    cfg = Settings(
        environment="production",
        service_token="a" * 40,
        terminal_secret="b" * 40,
    )
    validate_runtime_secrets(cfg)

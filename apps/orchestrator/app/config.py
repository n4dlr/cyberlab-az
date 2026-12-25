"""Orchestrator konfiqurasiya parametrləri və icazə verilən siyahı (Allowlist)."""

from functools import lru_cache
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    """Mühit dəyişənlərindən yüklənən konfiqurasiya."""

    app_name: str = "CyberLab Orchestrator"
    environment: str = "local"
    service_token: str = ""
    terminal_secret: str = ""
    docker_host: str = "tcp://docker-socket-proxy:2375"
    content_path: str = "/var/www/content"
    allowed_images: list[str] = [
        "cyberlab/m00-base:latest",
        "cyberlab/m01-linux:latest",
        "cyberlab/m02-network:latest",
        "cyberlab/m03-windows-sim:latest",
        "cyberlab/m04-dev:latest",
        "cyberlab/m05-security:latest",
        "cyberlab/m10-blueteam:latest",
        "cyberlab/m20-redteam:latest",
        "cyberlab/novnc-desktop:latest",
    ]
    allowed_network_profiles: list[str] = ["isolated_internal"]
    allowed_runtimes: list[str] = ["docker", "vm", "novnc"]
    max_cpu_limit: float = 2.0
    max_mem_limit_mb: int = 1024
    max_ttl_minutes: int = 120
    default_ttl_minutes: int = 60

    model_config = SettingsConfigDict(env_prefix="ORCH_", extra="ignore")


WEAK_SECRET_MARKERS = ("change-me", "placeholder", "dev_password")


def validate_runtime_secrets(settings: Settings) -> None:
    """Rejects missing or weak placeholder secrets in production/staging."""
    if settings.environment.lower() not in {"production", "staging"}:
        return
    for name, value in (
        ("ORCH_SERVICE_TOKEN", settings.service_token),
        ("ORCH_TERMINAL_SECRET", settings.terminal_secret),
    ):
        lower = value.lower()
        if not value or len(value) < 24 or any(m in lower for m in WEAK_SECRET_MARKERS):
            raise ValueError(f"{name} boş və ya zəifdir (minimum 24 simvol tələb olunur).")


@lru_cache
def get_settings() -> Settings:
    settings = Settings()
    validate_runtime_secrets(settings)
    return settings

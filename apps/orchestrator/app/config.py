"""Orchestrator konfiqurasiya parametrləri və icazə verilən siyahı (Allowlist)."""

from functools import lru_cache
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    """Mühit dəyişənlərindən yüklənən konfiqurasiya."""

    app_name: str = "CyberLab Orchestrator"
    environment: str = "local"
    service_token: str = "change-me-orchestrator-token"
    terminal_secret: str = "change-me-terminal-secret"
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


@lru_cache
def get_settings() -> Settings:
    return Settings()

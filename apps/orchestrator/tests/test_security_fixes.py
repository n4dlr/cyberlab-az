"""Security regression tests for lab answer hiding, safe tar extraction, and one-time tickets."""

from __future__ import annotations

import io
from pathlib import Path
import tarfile
import pytest

from app.config import Settings
from app.docker_runtime import DockerLabDriver, safe_extract_tar
from app.main import _consume_ticket_once


def test_build_lab_tar_never_includes_verify_or_solution(tmp_path: Path) -> None:
    lesson_dir = tmp_path / "M00-L01"
    lesson_dir.mkdir(parents=True)
    (lesson_dir / "verify.py").write_text("SECRET_ANSWER = 'do_not_leak'", encoding="utf-8")
    (lesson_dir / "solution.md").write_text("# Secret solution", encoding="utf-8")
    (lesson_dir / "lab_setup.sh").write_text("#!/bin/bash\nchown -R student:student /lab\necho ok\n", encoding="utf-8")
    fix = lesson_dir / "fixtures"
    fix.mkdir()
    (fix / "data.txt").write_text("harmless", encoding="utf-8")

    settings = Settings(content_path=str(tmp_path))
    driver = DockerLabDriver(settings=settings)
    tar_bytes = driver._build_lab_tar("M00-L01")
    assert tar_bytes is not None

    with tarfile.open(fileobj=io.BytesIO(tar_bytes), mode="r:") as tar:
        names = tar.getnames()
        assert "verify.py" not in names
        assert "solution.md" not in names
        assert "fixtures/data.txt" in names
        setup_text = tar.extractfile("lab_setup.sh").read().decode("utf-8")
        assert "chown " not in setup_text


def test_safe_extract_tar_blocks_symlinks_traversal_and_oversize(tmp_path: Path) -> None:
    # 1) Symlink rejected
    buf = io.BytesIO()
    with tarfile.open(fileobj=buf, mode="w") as tar:
        info = tarfile.TarInfo(name="evil_link")
        info.type = tarfile.SYMTYPE
        info.linkname = "/etc/passwd"
        tar.addfile(info)
    with pytest.raises(ValueError, match="Təhlükəli fayl"):
        safe_extract_tar([buf.getvalue()], tmp_path / "s1")

    # 2) Path traversal rejected
    buf2 = io.BytesIO()
    with tarfile.open(fileobj=buf2, mode="w") as tar:
        data = b"pwn"
        info = tarfile.TarInfo(name="../escape.txt")
        info.size = len(data)
        tar.addfile(info, io.BytesIO(data))
    with pytest.raises(ValueError, match="traversal"):
        safe_extract_tar([buf2.getvalue()], tmp_path / "s2")

    # 3) Oversize rejected
    with pytest.raises(ValueError, match="ölçüsü"):
        safe_extract_tar([b"A" * 1024], tmp_path / "s3", max_bytes=100)


def test_terminal_ticket_is_single_use() -> None:
    ticket = "unique-test-ticket-value-12345"
    assert _consume_ticket_once(ticket, 9999999999) is True
    assert _consume_ticket_once(ticket, 9999999999) is False

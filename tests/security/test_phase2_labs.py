"""PHASE 2 (M01-M05: 31 dərs) izolyasiyalı Docker lab verify.py və təhlükəsizlik testləri."""

from pathlib import Path
import re
import subprocess
import yaml

ROOT = Path(__file__).resolve().parents[2]

PHASE2_LESSONS = sorted(
    p.name for p in (ROOT / "content").iterdir()
    if p.is_dir() and re.match(r"^M0[1-5]-L\d{2}$", p.name)
)


def _extract_solution_bash(lesson_code: str) -> str:
    md = (ROOT / "content" / lesson_code / "solution.md").read_text(encoding="utf-8")
    match = re.search(r"```bash\n(.*?)\n```", md, re.DOTALL)
    assert match is not None, f"{lesson_code}/solution.md içində bash bloku tapılmadı"
    return match.group(1)


def test_phase2_lesson_structure_and_security_metadata() -> None:
    assert len(PHASE2_LESSONS) == 31, f"Gözlənilən 31 dərs, tapılan {len(PHASE2_LESSONS)}"

    for img_dir in ["m01-linux", "m02-network", "m03-windows-sim", "m04-dev", "m05-security"]:
        df = (ROOT / "labs/base-images" / img_dir / "Dockerfile").read_text(encoding="utf-8")
        assert "USER student" in df, f"{img_dir} Dockerfile USER student saxlamalıdır"

    for code in PHASE2_LESSONS:
        lesson_dir = ROOT / "content" / code
        for fname in ["lesson.md", "quiz.yaml", "cheatsheet.md", "lab.yaml", "verify.py", "solution.md"]:
            assert (lesson_dir / fname).is_file(), f"{code}/{fname} tapılmadı"

        lab = yaml.safe_load((lesson_dir / "lab.yaml").read_text(encoding="utf-8"))
        assert lab["network_profile"] == "isolated_internal"
        assert float(lab["cpu_limit"]) <= 2.0
        assert int(lab["mem_limit"]) <= 1024
        assert int(lab["ttl_minutes"]) == 60

        quiz = yaml.safe_load((lesson_dir / "quiz.yaml").read_text(encoding="utf-8"))
        assert len(quiz["questions"]) >= 8, f"{code} test sualı 8-dən azdır"


def test_phase2_all_31_labs_in_isolated_docker() -> None:
    images = {
        "cyberlab/m01-linux:latest": ROOT / "labs/base-images/m01-linux",
        "cyberlab/m02-network:latest": ROOT / "labs/base-images/m02-network",
        "cyberlab/m03-windows-sim:latest": ROOT / "labs/base-images/m03-windows-sim",
        "cyberlab/m04-dev:latest": ROOT / "labs/base-images/m04-dev",
        "cyberlab/m05-security:latest": ROOT / "labs/base-images/m05-security",
    }

    for tag, build_dir in images.items():
        exists = subprocess.run(["docker", "image", "inspect", tag], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL).returncode == 0
        if not exists:
            subprocess.run(["docker", "build", "-t", tag, str(build_dir)], check=True)

    # Hər baza obrazı üçün 1 uzunmüddətli izolyasiyalı test konteyneri işə salırıq və içində təmizləyib yoxlayırıq
    by_image: dict[str, list[str]] = {tag: [] for tag in images}
    for code in PHASE2_LESSONS:
        lab = yaml.safe_load((ROOT / "content" / code / "lab.yaml").read_text(encoding="utf-8"))
        by_image[lab["image"]].append(code)

    failures: list[str] = []
    for tag, codes in by_image.items():
        if not codes:
            continue
        ctr = f"p2-sec-{tag.split('/')[-1].split(':')[0]}"
        subprocess.run(["docker", "rm", "-f", ctr], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        subprocess.run(
            [
                "docker", "run", "-d",
                "--name", ctr,
                "--network", "none",
                "--cap-drop", "ALL",
                "--security-opt", "no-new-privileges:true",
                "--cpus", "0.5",
                "--memory", "256m",
                "--pids-limit", "64",
                "-v", f"{ROOT / 'content'}:/mnt/content:ro",
                tag,
                "sleep", "300",
            ],
            check=True,
        )
        try:
            for code in codes:
                setup_cmd = (
                    "rm -rf /workspace/* /workspace/.* 2>/dev/null || true; "
                    "mkdir -p /lab && rm -rf /lab/fixtures && "
                    f"cp /mnt/content/{code}/verify.py /lab/verify.py; "
                    f"if [ -f /mnt/content/{code}/lab_setup.sh ]; then bash /mnt/content/{code}/lab_setup.sh; fi; "
                    f"if [ -d /mnt/content/{code}/fixtures ]; then mkdir -p /lab/fixtures && cp -r /mnt/content/{code}/fixtures/. /lab/fixtures/; fi"
                )
                subprocess.run(["docker", "exec", "-u", "root", ctr, "bash", "-c", setup_cmd], check=True)

                empty_res = subprocess.run(
                    ["docker", "exec", ctr, "python3", "/lab/verify.py"],
                    capture_output=True,
                    text=True,
                )
                if empty_res.returncode == 0:
                    failures.append(f"{code}: Boş həll verify.py-dən keçdi!")
                    continue

                solve_bash = _extract_solution_bash(code)
                solve_res = subprocess.run(
                    ["docker", "exec", ctr, "bash", "-c", solve_bash],
                    capture_output=True,
                    text=True,
                )
                if solve_res.returncode != 0:
                    failures.append(f"{code} həll xətası: STDOUT={solve_res.stdout!r} STDERR={solve_res.stderr!r}")
                    continue

                subprocess.run(["docker", "exec", ctr, "bash", "-c", "rm -rf /workspace/* /workspace/.* 2>/dev/null || true"], check=True)
                reset_res = subprocess.run(
                    ["docker", "exec", ctr, "python3", "/lab/verify.py"],
                    capture_output=True,
                    text=True,
                )
                if reset_res.returncode == 0:
                    failures.append(f"{code}: Reset sonrası boş vəziyyət keçdi!")
        finally:
            subprocess.run(["docker", "rm", "-f", ctr], check=True)

    assert not failures, "\n".join(failures)

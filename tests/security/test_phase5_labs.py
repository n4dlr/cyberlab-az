"""PHASE 5 (M30, 6 Purple/Capstone dersi) izolyasiyali Docker lab testleri."""

from pathlib import Path
import re
import subprocess
import yaml

ROOT = Path(__file__).resolve().parents[2]
CONTENT = ROOT / "content"
PHASE5_CODES = [f"M30-L0{i}" for i in range(1, 7)]


def _extract_solution_cmd(solution_md: Path) -> str:
    txt = solution_md.read_text(encoding="utf-8")
    m = re.search(r"```bash\s*\n(.*?)\n```", txt, flags=re.S)
    assert m, f"No bash block in {solution_md}"
    return m.group(1).strip()


def test_phase5_lesson_structure_and_total_count() -> None:
    all_lessons = [p for p in CONTENT.iterdir() if p.is_dir() and (p / "lesson.md").exists()]
    assert len(all_lessons) == 91, f"Expected 91 total lessons, got {len(all_lessons)}"
    for code in PHASE5_CODES:
        d = CONTENT / code
        for fn in ["lesson.md", "quiz.yaml", "cheatsheet.md", "lab.yaml", "lab_setup.sh", "verify.py", "solution.md"]:
            assert (d / fn).exists(), f"Missing {d / fn}"
        lab = yaml.safe_load((d / "lab.yaml").read_text(encoding="utf-8"))
        assert lab["network_profile"] == "isolated_internal"
        assert lab["challenge"]["flag_mode"] == "dynamic_hmac"


def test_phase5_all_6_m30_labs_in_isolated_docker() -> None:
    for code in PHASE5_CODES:
        d = CONTENT / code
        setup = (d / "lab_setup.sh").read_text(encoding="utf-8")
        verify = (d / "verify.py").read_text(encoding="utf-8")
        sol_cmd = _extract_solution_cmd(d / "solution.md")

        cname = f"p5-sec-{code.lower()}"
        subprocess.run(["docker", "rm", "-f", cname], capture_output=True)
        try:
            subprocess.run(
                [
                    "docker", "run", "-d", "--name", cname,
                    "--network", "none",
                    "--cap-drop", "ALL",
                    "--security-opt", "no-new-privileges:true",
                    "--pids-limit", "64",
                    "--memory", "256m",
                    "--cpus", "0.5",
                    "cyberlab/m10-blueteam:latest",
                    "sleep", "120",
                ],
                capture_output=True, text=True, check=True,
            )
            assert subprocess.run(["docker", "exec", "-i", cname, "bash", "-s"], input=setup, text=True, capture_output=True).returncode == 0
            assert subprocess.run(["docker", "exec", "-i", cname, "python3", "-"], input=verify, text=True, capture_output=True).returncode != 0
            assert subprocess.run(["docker", "exec", "-i", cname, "bash", "-lc", sol_cmd], text=True, capture_output=True).returncode == 0
            assert subprocess.run(["docker", "exec", "-i", cname, "python3", "-"], input=verify, text=True, capture_output=True).returncode == 0
            subprocess.run(["docker", "exec", cname, "rm", "-rf", "/lab/workspace/answer.txt"], check=True)
            assert subprocess.run(["docker", "exec", "-i", cname, "python3", "-"], input=verify, text=True, capture_output=True).returncode != 0
        finally:
            subprocess.run(["docker", "rm", "-f", cname], capture_output=True)

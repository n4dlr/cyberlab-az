"""PHASE 4 (M20-M23, 25 Red Team dersi) izolyasiyali Docker lab testleri."""

from pathlib import Path
import re
import subprocess
import yaml

ROOT = Path(__file__).resolve().parents[2]
CONTENT = ROOT / "content"
PHASE4_CODES = [
    *[f"M20-L0{i}" for i in range(1, 4)],
    *[f"M21-L0{i}" for i in range(1, 9)],
    *[f"M22-L0{i}" for i in range(1, 7)],
    *[f"M23-L0{i}" for i in range(1, 9)],
]


def _extract_solution_cmd(solution_md: Path) -> str:
    txt = solution_md.read_text(encoding="utf-8")
    m = re.search(r"```bash\s*\n(.*?)\n```", txt, flags=re.S)
    assert m, f"No bash block in {solution_md}"
    return m.group(1).strip()


def test_phase4_lesson_structure_and_metadata() -> None:
    assert len(PHASE4_CODES) == 25
    for code in PHASE4_CODES:
        d = CONTENT / code
        for fn in ["lesson.md", "quiz.yaml", "cheatsheet.md", "lab.yaml", "lab_setup.sh", "verify.py", "solution.md"]:
            assert (d / fn).exists(), f"Missing {d / fn}"
        lab = yaml.safe_load((d / "lab.yaml").read_text(encoding="utf-8"))
        assert lab["image"] == "cyberlab/m20-redteam:latest"
        assert lab["network_profile"] == "isolated_internal"
        assert lab["challenge"]["flag_mode"] == "dynamic_hmac"
        assert len(lab["hints"]) == 3
        quiz = yaml.safe_load((d / "quiz.yaml").read_text(encoding="utf-8"))
        assert len(quiz["questions"]) >= 8


def test_phase4_all_25_labs_in_isolated_docker() -> None:
    for code in PHASE4_CODES:
        d = CONTENT / code
        setup = (d / "lab_setup.sh").read_text(encoding="utf-8")
        verify = (d / "verify.py").read_text(encoding="utf-8")
        sol_cmd = _extract_solution_cmd(d / "solution.md")

        cname = f"p4-sec-{code.lower()}"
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
                    "cyberlab/m20-redteam:latest",
                    "sleep", "120",
                ],
                capture_output=True, text=True, check=True,
            )
            r_setup = subprocess.run(
                ["docker", "exec", "-i", cname, "bash", "-s"],
                input=setup, text=True, capture_output=True,
            )
            assert r_setup.returncode == 0, f"{code} setup failed: {r_setup.stderr}"

            r_empty = subprocess.run(
                ["docker", "exec", "-i", cname, "python3", "-"],
                input=verify, text=True, capture_output=True,
            )
            assert r_empty.returncode != 0, f"{code} empty workspace unexpectedly passed!"

            r_sol = subprocess.run(
                ["docker", "exec", "-i", cname, "bash", "-lc", sol_cmd],
                text=True, capture_output=True,
            )
            assert r_sol.returncode == 0, f"{code} solution cmd failed: {r_sol.stderr}"

            r_pass = subprocess.run(
                ["docker", "exec", "-i", cname, "python3", "-"],
                input=verify, text=True, capture_output=True,
            )
            assert r_pass.returncode == 0, f"{code} verify after solution failed: {r_pass.stdout} {r_pass.stderr}"

            subprocess.run(["docker", "exec", cname, "rm", "-rf", "/lab/workspace/answer.txt"], check=True)
            r_reset = subprocess.run(
                ["docker", "exec", "-i", cname, "python3", "-"],
                input=verify, text=True, capture_output=True,
            )
            assert r_reset.returncode != 0, f"{code} verify after reset unexpectedly passed!"
        finally:
            subprocess.run(["docker", "rm", "-f", cname], capture_output=True)

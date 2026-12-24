"""PHASE 3 (M10-M14, 25 Blue Team dersi) izolyasiyali Docker lab testleri."""

from pathlib import Path
import re
import subprocess
import yaml

ROOT = Path(__file__).resolve().parents[2]
CONTENT = ROOT / "content"
PHASE3_CODES = [
    *[f"M10-L0{i}" for i in range(1, 7)],
    *[f"M11-L0{i}" for i in range(1, 6)],
    *[f"M12-L0{i}" for i in range(1, 7)],
    *[f"M13-L0{i}" for i in range(1, 6)],
    *[f"M14-L0{i}" for i in range(1, 4)],
]


def _extract_solution_cmd(solution_md: Path) -> str:
    txt = solution_md.read_text(encoding="utf-8")
    m = re.search(r"```bash\s*\n(.*?)\n```", txt, flags=re.S)
    assert m, f"No bash block in {solution_md}"
    return m.group(1).strip()


def test_phase3_lesson_structure_and_metadata() -> None:
    assert len(PHASE3_CODES) == 25
    for code in PHASE3_CODES:
        d = CONTENT / code
        for fn in ["lesson.md", "quiz.yaml", "cheatsheet.md", "lab.yaml", "lab_setup.sh", "verify.py", "solution.md"]:
            assert (d / fn).exists(), f"Missing {d / fn}"
        lab = yaml.safe_load((d / "lab.yaml").read_text(encoding="utf-8"))
        assert lab["image"] == "cyberlab/m10-blueteam:latest"
        assert lab["network_profile"] == "isolated_internal"
        assert lab["challenge"]["flag_mode"] == "dynamic_hmac"
        assert len(lab["hints"]) == 3
        quiz = yaml.safe_load((d / "quiz.yaml").read_text(encoding="utf-8"))
        assert len(quiz["questions"]) >= 8


def test_phase3_all_25_labs_in_isolated_docker() -> None:
    for code in PHASE3_CODES:
        d = CONTENT / code
        setup = (d / "lab_setup.sh").read_text(encoding="utf-8")
        verify = (d / "verify.py").read_text(encoding="utf-8")
        sol_cmd = _extract_solution_cmd(d / "solution.md")

        cname = f"p3-sec-{code.lower()}"
        subprocess.run(["docker", "rm", "-f", cname], capture_output=True)
        try:
            start = subprocess.run(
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
            assert start.returncode == 0

            # Setup fixtures (runs as student since cap_drop=ALL removes CAP_DAC_OVERRIDE)
            r_setup = subprocess.run(
                ["docker", "exec", "-i", cname, "bash", "-s"],
                input=setup.replace("chown -R student:student /lab/workspace\n", ""),
                text=True, capture_output=True,
            )
            assert r_setup.returncode == 0, f"{code} setup failed: {r_setup.stderr}"

            # 1) Empty workspace must FAIL
            r_empty = subprocess.run(
                ["docker", "exec", "-i", cname, "python3", "-"],
                input=verify, text=True, capture_output=True,
            )
            assert r_empty.returncode != 0, f"{code} empty workspace unexpectedly passed!"

            # 2) Reference solution must PASS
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

            # 3) Reset workspace must FAIL again
            subprocess.run(["docker", "exec", cname, "rm", "-rf", "/lab/workspace/answer.txt"], check=True)
            r_reset = subprocess.run(
                ["docker", "exec", "-i", cname, "python3", "-"],
                input=verify, text=True, capture_output=True,
            )
            assert r_reset.returncode != 0, f"{code} verify after reset unexpectedly passed!"
        finally:
            subprocess.run(["docker", "rm", "-f", cname], capture_output=True)

"""PHASE 3 Playwright E2E testləri: CTF kataloqu, Challenge səhifəsi, Leaderboard, Instructor RBAC və 360px mobil."""

from pathlib import Path
import os
import time
from playwright.sync_api import sync_playwright

BASE_URL = os.environ.get("E2E_BASE_URL", "http://127.0.0.1:8080")


def test_phase3_ctf_and_leaderboard_e2e() -> None:
    unique_email = f"p3_e2e_{int(time.time())}@example.az"
    system_chromium = "/usr/bin/chromium"
    launch_kwargs = {"headless": True}
    if Path(system_chromium).exists() and not os.environ.get("PLAYWRIGHT_USE_BUNDLED"):
        launch_kwargs["executable_path"] = system_chromium

    with sync_playwright() as p:
        browser = p.chromium.launch(**launch_kwargs)
        try:
            ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            page = ctx.new_page()

            # Register + ethics
            page.goto(f"{BASE_URL}/register", wait_until="networkidle")
            page.fill("#name", "Phase3 Tələbə")
            page.fill("#email", unique_email)
            page.fill("#password", "StrongPass123!")
            page.fill("#password_confirmation", "StrongPass123!")
            page.check("input[name='accept_ethics']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            # CTF catalog
            page.goto(f"{BASE_URL}/challenges", wait_until="networkidle")
            assert "CTF Kataloqu" in page.content()
            assert "M10-L01" in page.content()

            # 360px mobile overflow check on /challenges
            page.set_viewport_size({"width": 360, "height": 800})
            overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow, "/challenges səhifəsində 360px mobil overflow var"

            # Open challenge detail
            page.goto(f"{BASE_URL}/challenges/ctf-m10-l01", wait_until="networkidle")
            assert "Flag Göndər" in page.content()
            overflow_c = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow_c, "/challenges/ctf-m10-l01 səhifəsində 360px mobil overflow var"

            # Submit wrong flag -> error message
            page.fill("#flag-input", "CYBERLAB{invalid_flag}")
            page.click("button:has-text('Göndər')")
            page.wait_for_load_state("networkidle")
            assert "Flag səhvdir" in page.content()

            # Leaderboard
            page.goto(f"{BASE_URL}/leaderboard", wait_until="networkidle")
            assert "Reytinq Cədvəli" in page.content()
            overflow_l = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow_l, "/leaderboard səhifəsində 360px mobil overflow var"

            # Student cannot access /instructor (403)
            resp = page.goto(f"{BASE_URL}/instructor", wait_until="networkidle")
            assert resp is not None and resp.status == 403

            ctx.close()
        finally:
            browser.close()

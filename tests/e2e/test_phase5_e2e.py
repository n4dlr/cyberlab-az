"""PHASE 5 Playwright E2E testləri: Komandalar (/teams) yaratma və 360px mobil yoxlaması."""

from pathlib import Path
import os
import time
from playwright.sync_api import sync_playwright

BASE_URL = os.environ.get("E2E_BASE_URL", "http://127.0.0.1:8080")


def test_phase5_teams_e2e() -> None:
    ts = int(time.time())
    unique_email = f"p5_e2e_{ts}@example.az"
    team_name = f"Squad-{ts}"
    system_chromium = "/usr/bin/chromium"
    launch_kwargs = {"headless": True}
    if Path(system_chromium).exists() and not os.environ.get("PLAYWRIGHT_USE_BUNDLED"):
        launch_kwargs["executable_path"] = system_chromium

    with sync_playwright() as p:
        browser = p.chromium.launch(**launch_kwargs)
        try:
            ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            page = ctx.new_page()

            page.goto(f"{BASE_URL}/register", wait_until="networkidle")
            page.fill("#name", "Phase5 Tələbə")
            page.fill("#email", unique_email)
            page.fill("#password", "StrongPass123!")
            page.fill("#password_confirmation", "StrongPass123!")
            page.check("input[name='accept_ethics']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            page.goto(f"{BASE_URL}/teams", wait_until="networkidle")
            assert "Komandalar və CTF Yarışları" in page.content()

            page.set_viewport_size({"width": 360, "height": 800})
            overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow, "/teams səhifəsində 360px mobil overflow var"

            page.fill("#team-name", team_name)
            page.click("button:has-text('Yarat')")
            page.wait_for_load_state("networkidle")
            assert f"Komanda yaradıldı: {team_name}" in page.content()
            assert "Dəvət kodu" in page.content()

            ctx.close()
        finally:
            browser.close()

"""PHASE 4 Playwright E2E testləri: Red Team CTF kataloqu və Hesabat Redaktoru (/reports) + 360px mobil."""

from pathlib import Path
import os
import time
from playwright.sync_api import sync_playwright

BASE_URL = os.environ.get("E2E_BASE_URL", "http://127.0.0.1:8080")


def test_phase4_reports_and_redteam_e2e() -> None:
    unique_email = f"p4_e2e_{int(time.time())}@example.az"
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
            page.fill("#name", "Phase4 Tələbə")
            page.fill("#email", unique_email)
            page.fill("#password", "StrongPass123!")
            page.fill("#password_confirmation", "StrongPass123!")
            page.check("input[name='accept_ethics']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            # Red Team challenge listed
            page.goto(f"{BASE_URL}/challenges?category=web", wait_until="networkidle")
            assert "M21-L02" in page.content()

            # Report Editor page
            page.goto(f"{BASE_URL}/reports", wait_until="networkidle")
            assert "Hesabat Redaktoru" in page.content()

            page.set_viewport_size({"width": 360, "height": 800})
            overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow, "/reports səhifəsində 360px mobil overflow var"

            page.fill("#body_md", "## Executive Summary\nİcazəli lab pentest hesabatı: zəiflik aşkarlandı və remediation tövsiyə edildi.")
            page.click("button:has-text('Hesabatı Göndər')")
            page.wait_for_load_state("networkidle")
            assert "Hesabat uğurla göndərildi" in page.content()
            assert "Executive Summary" in page.content()

            ctx.close()
        finally:
            browser.close()

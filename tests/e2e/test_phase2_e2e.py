"""PHASE 2 Playwright E2E testləri: Canlı Docker Orchestrator lab start -> WebSocket xterm.js terminal -> verify -> extend -> reset -> stop."""

from pathlib import Path
import os
import time
from playwright.sync_api import sync_playwright

BASE_URL = os.environ.get("E2E_BASE_URL", "http://127.0.0.1:8080")


def test_phase2_live_lab_and_terminal_e2e() -> None:
    unique_email = f"p2_e2e_{int(time.time())}@example.az"
    system_chromium = "/usr/bin/chromium"
    launch_kwargs = {"headless": True}
    if Path(system_chromium).exists() and not os.environ.get("PLAYWRIGHT_USE_BUNDLED"):
        launch_kwargs["executable_path"] = system_chromium

    with sync_playwright() as p:
        browser = p.chromium.launch(**launch_kwargs)
        try:
            ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            page = ctx.new_page()

            # Qeydiyyat + etika
            page.goto(f"{BASE_URL}/register", wait_until="networkidle")
            page.fill("#name", "Phase2 Tələbə")
            page.fill("#email", unique_email)
            page.fill("#password", "StrongPass123!")
            page.fill("#password_confirmation", "StrongPass123!")
            page.check("input[name='accept_ethics']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            # M00-L01 dərsinə keç və Praktiki Labı Aç düyməsinə bas
            page.goto(f"{BASE_URL}/lessons/m00-l01-komputer-nece-isleyir", wait_until="networkidle")
            page.click("a:has-text('Praktiki Labı Aç'):visible")
            page.wait_for_load_state("networkidle")
            assert "/labs/" in page.url

            # 360px mobil yoxlaması (üfüqi daşma olmamalıdır)
            page.set_viewport_size({"width": 360, "height": 800})
            overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth")
            assert not overflow, "Lab səhifəsində 360px mobil overflow var"
            page.set_viewport_size({"width": 1280, "height": 800})

            # Labı Başlat (real Docker konteyneri Orchestrator vasitəsilə yaranır)
            page.click("button:has-text('Labı Başlat')")
            page.wait_for_selector("#xterm-container", timeout=20000)

            # WebSocket terminal bağlantısının 'Bağlıdır' vəziyyətinə çatmasını gözlə
            page.wait_for_function(
                "() => document.getElementById('terminal-status')?.textContent?.includes('Bağlıdır')",
                timeout=15000,
            )

            # Verify (boş workspace ilə fail olmalıdır, amma canlı exec işlədiyini sübut edir)
            page.click("button:has-text('Yoxla (Verify)')")
            page.wait_for_load_state("networkidle")
            assert "Hələ tamamlanmayıb" in page.content()

            # Vaxtı uzat (+30 dəq)
            page.click("button:has-text('Vaxtı Uzat')")
            page.wait_for_load_state("networkidle")
            assert "Lab müddəti 30 dəqiqə uzadıldı" in page.content()

            # Sıfırla (Reset)
            page.click("button:has-text('Sıfırla (Reset)')")
            page.wait_for_load_state("networkidle")
            assert "Lab təmiz vəziyyətə sıfırlandı" in page.content()

            # Dayandır (Stop)
            page.click("button:has-text('Dayandır (Stop)')")
            page.wait_for_load_state("networkidle")
            assert "Lab dayandırıldı" in page.content()

            ctx.close()
        finally:
            browser.close()

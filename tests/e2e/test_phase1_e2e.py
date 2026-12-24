"""PHASE 1 Playwright E2E testləri (360px mobil + desktop, klaviatura/a11y, tam öyrənmə axını)."""

from pathlib import Path
import os
import time
import pytest
from playwright.sync_api import sync_playwright

BASE_URL = os.environ.get("E2E_BASE_URL", "http://127.0.0.1:8080")


def _no_horizontal_overflow(page) -> None:
    overflow = page.evaluate(
        "() => document.documentElement.scrollWidth > document.documentElement.clientWidth"
    )
    assert not overflow, f"Üfüqi daşma (horizontal overflow) aşkarlandı: {page.url}"


def test_phase1_end_to_end_mobile_and_desktop() -> None:
    unique_email = f"e2e_{int(time.time())}@example.az"
    system_chromium = "/usr/bin/chromium"
    launch_kwargs = {"headless": True}
    if Path(system_chromium).exists() and not os.environ.get("PLAYWRIGHT_USE_BUNDLED"):
        launch_kwargs["executable_path"] = system_chromium

    with sync_playwright() as p:
        browser = p.chromium.launch(**launch_kwargs)
        try:
            # 1. 360px Mobil görünüş və tema/klaviatura/landmark yoxlaması
            mobile_ctx = browser.new_context(viewport={"width": 360, "height": 800})
            m_page = mobile_ctx.new_page()
            m_page.goto(BASE_URL, wait_until="networkidle")
            assert "CyberLab AZ" in m_page.title()
            _no_horizontal_overflow(m_page)

            # Skip link və tema dəyişmə klaviatura/klik yoxlaması
            assert m_page.locator("a.skip-link").count() == 1
            assert m_page.locator("main#main-content").count() == 1
            initial_theme = m_page.locator("html").get_attribute("data-theme")
            m_page.click("#theme-toggle")
            toggled_theme = m_page.locator("html").get_attribute("data-theme")
            assert toggled_theme != initial_theme

            # Mobil menyu düyməsi
            m_page.click("#mobile-menu-toggle")
            assert m_page.locator("#mobile-nav").is_visible()
            _no_horizontal_overflow(m_page)
            mobile_ctx.close()

            # 2. Desktop tam istifadəçi axını
            ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            page = ctx.new_page()
            page.goto(f"{BASE_URL}/register", wait_until="networkidle")
            _no_horizontal_overflow(page)

            page.fill("#name", "E2E Tələbə")
            page.fill("#email", unique_email)
            page.fill("#password", "StrongPass123!")
            page.fill("#password_confirmation", "StrongPass123!")
            page.check("input[name='accept_ethics']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            # İlkin səviyyə testi
            assert "/placement-test" in page.url
            _no_horizontal_overflow(page)
            page.check("input[name='answers[q1]'][value='a']")
            page.check("input[name='answers[q2]'][value='a']")
            page.check("input[name='answers[q3]'][value='a']")
            page.click("main button[type='submit']")
            page.wait_for_load_state("networkidle")

            # Roadmap: M00-L01 açıq, M00-L02 kilidli
            assert "/roadmap" in page.url
            _no_horizontal_overflow(page)
            content = page.content()
            assert "M00-L01" in content
            assert "M00-L02" in content

            # Dərsi aç
            page.goto(f"{BASE_URL}/lessons/m00-l01-komputer-nece-isleyir", wait_until="networkidle")
            _no_horizontal_overflow(page)
            assert "Kompüter necə işləyir" in page.content()

            # Qeyd saxla
            page.fill("#note-body", "E2E şəxsi qeydim")
            page.click("button:has-text('Qeydi yadda saxla')")
            page.wait_for_load_state("networkidle")
            assert "E2E şəxsi qeydim" in page.input_value("#note-body")

            # Dərsi tamamlandı kimi işarələ
            page.click("button:has-text('Dərsi tamamlandı kimi işarələ')")
            page.wait_for_load_state("networkidle")

            # M00-L02 artıq açılmalıdır
            page.goto(f"{BASE_URL}/lessons/m00-l02-say-sistemleri-ve-kodlasdirma", wait_until="networkidle")
            assert "Say sistemləri və kodlaşdırma" in page.content()

            # Lüğət, Cheat Sheet, Review, Profil və 404 səhifələri
            for path in ["/glossary", "/cheatsheets", "/review", "/profile"]:
                page.goto(f"{BASE_URL}{path}", wait_until="networkidle")
                _no_horizontal_overflow(page)

            resp = page.goto(f"{BASE_URL}/movcud-olmayan-sehife", wait_until="networkidle")
            assert resp is not None and resp.status == 404
            assert "404" in page.content()
            ctx.close()
        finally:
            browser.close()

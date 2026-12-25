document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const savedTheme = localStorage.getItem('cyberlab_theme');
    if (savedTheme && !html.dataset.userThemeLocked) {
        html.setAttribute('data-theme', savedTheme);
    }

    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', next);
            localStorage.setItem('cyberlab_theme', next);
            themeBtn.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
        });
    }

    const menuBtn = document.getElementById('mobile-menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            mobileNav.classList.toggle('hidden');
        });
    }

    // 1. Copy-to-clipboard buttons on all code blocks
    document.querySelectorAll('pre').forEach((pre) => {
        if (pre.dataset.copyAttached) return;
        pre.dataset.copyAttached = '1';
        pre.classList.add('relative', 'group');

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = 'Kopyala';
        btn.setAttribute('aria-label', 'Kodu kopyala');
        btn.className = 'elevated text-[11px] font-sans px-2.5 py-1 absolute top-2 right-2 opacity-100 cursor-pointer';
        btn.addEventListener('click', async () => {
            const code = pre.querySelector('code')?.innerText ?? pre.innerText;
            try {
                await navigator.clipboard.writeText(code.trim());
                btn.textContent = 'Kopyalandı ✓';
                setTimeout(() => { btn.textContent = 'Kopyala'; }, 1600);
            } catch {
                btn.textContent = 'Xəta';
                setTimeout(() => { btn.textContent = 'Kopyala'; }, 1600);
            }
        });
        pre.appendChild(btn);
    });

    // 2. Live search & filter on /challenges
    const ctfSearch = document.getElementById('ctf-search');
    const ctfDiff = document.getElementById('ctf-difficulty');
    const ctfStatus = document.getElementById('ctf-status');
    const ctfCards = Array.from(document.querySelectorAll('[data-ctf-card]'));
    const ctfCount = document.getElementById('ctf-visible-count');

    const applyCtfFilter = () => {
        if (!ctfCards.length) return;
        const q = (ctfSearch?.value || '').trim().toLowerCase();
        const diff = ctfDiff?.value || '';
        const st = ctfStatus?.value || '';
        let shown = 0;

        ctfCards.forEach((card) => {
            const text = (card.dataset.search || '').toLowerCase();
            const cardDiff = card.dataset.difficulty || '';
            const cardSolved = card.dataset.solved || '0';
            const okQ = !q || text.includes(q);
            const okD = !diff || cardDiff === diff;
            const okS = !st || (st === 'solved' ? cardSolved === '1' : cardSolved === '0');
            const visible = okQ && okD && okS;
            card.classList.toggle('hidden', !visible);
            if (visible) shown += 1;
        });

        if (ctfCount) ctfCount.textContent = String(shown);
    };

    ctfSearch?.addEventListener('input', applyCtfFilter);
    ctfDiff?.addEventListener('change', applyCtfFilter);
    ctfStatus?.addEventListener('change', applyCtfFilter);

    // 3. Safe live Markdown preview on /reports
    const reportTextarea = document.getElementById('body_md');
    const reportPreview = document.getElementById('report-preview');
    const escapeHtml = (str) => str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    const renderSafeMarkdown = (md) => {
        let htmlOut = escapeHtml(md);
        htmlOut = htmlOut.replace(/^### (.+)$/gm, '<h3 class="font-bold text-sm mt-3">$1</h3>');
        htmlOut = htmlOut.replace(/^## (.+)$/gm, '<h2 class="font-bold text-base mt-3">$1</h2>');
        htmlOut = htmlOut.replace(/^# (.+)$/gm, '<h1 class="font-bold text-lg mt-3">$1</h1>');
        htmlOut = htmlOut.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        htmlOut = htmlOut.replace(/`([^`]+)`/g, '<code class="px-1 rounded elevated">$1</code>');
        htmlOut = htmlOut.replace(/\n/g, '<br>');
        return htmlOut || '<span class="text-muted">Önizləmə üçün solda mətn yazın...</span>';
    };

    if (reportTextarea && reportPreview) {
        const syncPreview = () => { reportPreview.innerHTML = renderSafeMarkdown(reportTextarea.value); };
        reportTextarea.addEventListener('input', syncPreview);
        syncPreview();
    }

    // 4. Print button (CSP-safe replacement for inline onclick="window.print()")
    document.querySelectorAll('[data-print-page]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });

    // 5. Ctrl+K / Cmd+K quick navigation palette
    document.addEventListener('keydown', (ev) => {
        if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === 'k') {
            ev.preventDefault();
            const searchInput = document.getElementById('ctf-search') || document.getElementById('mob-search');
            if (searchInput) {
                searchInput.focus();
            } else {
                window.location.href = '/roadmap';
            }
        }
    });

    // 6. Collapsible desktop sidebar
    const sidebar = document.getElementById('desktop-sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    if (sidebar && sidebarToggle) {
        const applySidebarState = (collapsed) => {
            sidebar.classList.toggle('lg:hidden', collapsed);
            sidebar.classList.toggle('lg:flex', !collapsed);
            sidebarToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        };
        const storedCollapsed = localStorage.getItem('cyberlab_sidebar_collapsed') === '1';
        applySidebarState(storedCollapsed);
        sidebarToggle.addEventListener('click', () => {
            const nextCollapsed = !sidebar.classList.contains('lg:hidden');
            localStorage.setItem('cyberlab_sidebar_collapsed', nextCollapsed ? '1' : '0');
            applySidebarState(nextCollapsed);
        });
    }

    // 7. Single-question-per-screen Quiz Stepper
    const quizForm = document.getElementById('quiz-stepper-form');
    if (quizForm) {
        const steps = Array.from(quizForm.querySelectorAll('[data-quiz-step]'));
        const prevBtn = document.getElementById('quiz-prev-btn');
        const nextBtn = document.getElementById('quiz-next-btn');
        const submitBtn = document.getElementById('quiz-submit-btn');
        const wrap = document.getElementById('quiz-progress-bar-wrap');
        const label = document.getElementById('quiz-step-label');
        const fill = document.getElementById('quiz-progress-fill');
        if (steps.length > 1 && prevBtn && nextBtn && submitBtn && wrap && label && fill) {
            let current = 0;
            wrap.classList.remove('hidden');
            const renderStep = () => {
                steps.forEach((el, idx) => el.classList.toggle('hidden', idx !== current));
                label.textContent = `Sual ${current + 1} / ${steps.length}`;
                fill.style.width = `${Math.round(((current + 1) / steps.length) * 100)}%`;
                prevBtn.classList.toggle('hidden', current === 0);
                nextBtn.classList.toggle('hidden', current === steps.length - 1);
                submitBtn.classList.toggle('hidden', current !== steps.length - 1);
            };
            prevBtn.addEventListener('click', () => {
                if (current > 0) {
                    current -= 1;
                    renderStep();
                }
            });
            nextBtn.addEventListener('click', () => {
                const checked = steps[current].querySelector('input[type="radio"]:checked');
                if (!checked) {
                    const first = steps[current].querySelector('input[type="radio"]');
                    first?.reportValidity();
                    return;
                }
                if (current < steps.length - 1) {
                    current += 1;
                    renderStep();
                }
            });
            renderStep();
        }
    }
});

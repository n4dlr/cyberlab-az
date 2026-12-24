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
        btn.className = 'elevated text-[11px] font-sans px-2 py-1 rounded absolute top-2 right-2 opacity-80 hover:opacity-100 transition cursor-pointer';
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

    // 4. noVNC WebSocket proxy handshake button
    const novncBtn = document.getElementById('novnc-connect-btn');
    const novncStatus = document.getElementById('novnc-status');
    if (novncBtn && novncStatus) {
        novncBtn.addEventListener('click', async () => {
            novncStatus.textContent = 'Bilet alınır...';
            try {
                const res = await fetch(novncBtn.dataset.ticketUrl, { headers: { Accept: 'application/json' } });
                const data = await res.json();
                const proto = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
                const ws = new WebSocket(`${proto}//${window.location.host}/ws/lab-instances/${data.instance_id}/novnc?token=${encodeURIComponent(data.ticket)}`);
                ws.onmessage = (ev) => {
                    novncStatus.textContent = `Qoşuldu: ${ev.data}`;
                    ws.close();
                };
                ws.onerror = () => { novncStatus.textContent = 'noVNC WebSocket xətası.'; };
            } catch {
                novncStatus.textContent = 'noVNC qoşulması uğursuz oldu.';
            }
        });
    }
});

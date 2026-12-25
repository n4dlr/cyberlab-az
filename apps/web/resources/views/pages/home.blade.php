@extends('layouts.app')
@section('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')

@section('content')
{{-- Hero: single H1, single primary CTA, no carousel --}}
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center pt-2 pb-10 sm:py-10">
    <div class="lg:col-span-7 space-y-6">
        <span class="pill">
            <span class="status-dot" aria-hidden="true"></span>
            0-dan Peşəkar Səviyyəyə • İzolyasiyalı Laboratoriya
        </span>
        <h1 class="text-3xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight leading-[1.12]">
            Azərbaycan dilində praktiki <span class="text-gradient">Kibertəhlükəsizlik</span> və CTF Platforması
        </h1>
        <p class="text-base sm:text-lg text-muted reading-measure">
            Baza nəzəriyyədən Red, Blue və Purple Team səviyyəsinə qədər: hər dərsdə real Docker laboratoriyası (<code>xterm.js</code>), canlı zəif veb hədəflər və dinamik HMAC flag sistemi.
        </p>
        <div class="flex flex-wrap items-center gap-4 pt-1">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary text-sm px-6">Şəxsi panelə keç →</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary text-sm px-6">Öyrənməyə başla →</a>
            @endauth
            <span class="text-xs text-muted font-mono">
                {{ $lessonCount }} dərs • 16 modul • {{ $termCount }} termin
            </span>
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="terminal-mock overflow-hidden font-mono text-xs text-slate-200">
            <div class="flex items-center justify-between gap-2 px-3 sm:px-4 py-2.5 border-b" style="border-color: var(--border-color); background: #0d141d;">
                <div class="flex items-center gap-1.5 shrink-0" aria-hidden="true">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                </div>
                <span class="text-[11px] text-slate-400 truncate min-w-0">student@cyberlab-m21-l02</span>
                <span class="text-[10px] text-slate-400 whitespace-nowrap shrink-0">NÜMUNƏ (EXAMPLE)</span>
            </div>
            <div class="p-4 sm:p-5 space-y-2.5 leading-relaxed">
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~/workspace</span>$ curl -s http://127.0.0.1:8088/health</p>
                <p class="text-slate-400">{"status": "ok"}</p>
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~/workspace</span>$ curl -sgG /search --data-urlencode "q=' UNION..."</p>
                <p class="text-amber-300">[+] Extracted row: INTERNAL_VAULT</p>
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~/workspace</span>$ python3 verify.py</p>
                <p class="text-emerald-400 font-semibold">✓ PASS: Live SQL Injection verified</p>
                <p class="pt-1 border-t text-sky-300" style="border-color: rgba(148,163,184,0.14);">CYBERLAB{ctf-m21-l02_••••••••••••}</p>
            </div>
        </div>
    </div>
</section>

{{-- Security guarantees strip --}}
<section class="surface p-4 sm:p-5 mb-10 grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
    <div class="flex items-center gap-3">
        <span class="icon-box" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8.5-7 9-4-.5-7-4.5-7-9V7l7-4z"/></svg>
        </span>
        <div>
            <p class="font-bold">İzolyasiyalı Şəbəkə</p>
            <p class="text-muted">internal: true, internet yoxdur</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="icon-box" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </span>
        <div>
            <p class="font-bold">Hardened Konteyner</p>
            <p class="text-muted">cap_drop: ALL, non-root</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="icon-box" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
        </span>
        <div>
            <p class="font-bold">Dinamik HMAC Flag</p>
            <p class="text-muted">Hər istifadəçiyə unikal</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="icon-box" aria-hidden="true">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </span>
        <div>
            <p class="font-bold">Argon2id + 2FA</p>
            <p class="text-muted">RBAC və audit jurnalı</p>
        </div>
    </div>
</section>

{{-- Learning Content (max 3 columns desktop, 1 column mobile) --}}
<section class="mb-10">
    <p class="eyebrow mb-1">Kurikulum</p>
    <h2 class="text-xl sm:text-2xl font-bold mb-5">Öyrənmə Modulları (Learning Content)</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <article class="surface card-hover p-6 flex flex-col justify-between gap-4 border-t-2" style="border-top-color: var(--accent);">
            <div class="space-y-2">
                <span class="pill">▣ M00–M05 • Baza</span>
                <h3 class="font-bold text-lg">Təməl və Sistemlər</h3>
                <p class="text-sm text-muted">Linux, Şəbəkə, Windows, Bash/Python/SQL/C və kriptoqrafiya əsasları.</p>
            </div>
            <p class="text-xs text-muted font-mono">35 dərs • Başlanğıc → Orta</p>
        </article>
        <article class="surface card-hover p-6 flex flex-col justify-between gap-4 border-t-2" style="border-top-color: var(--success);">
            <div class="space-y-2">
                <span class="pill" style="color: var(--success); border-color: rgba(52,211,153,0.4); background: rgba(52,211,153,0.1);">▣ M10–M14 • Müdafiə</span>
                <h3 class="font-bold text-lg">Blue Team və SOC</h3>
                <p class="text-sm text-muted">Log analizi, Wazuh, Sigma, YARA, Suricata, Incident Response və forensika.</p>
            </div>
            <p class="text-xs text-muted font-mono">25 dərs • Orta → İrəli</p>
        </article>
        <article class="surface card-hover p-6 flex flex-col justify-between gap-4 border-t-2" style="border-top-color: var(--danger);">
            <div class="space-y-2">
                <span class="pill" style="color: var(--danger); border-color: rgba(251,113,133,0.4); background: rgba(251,113,133,0.1);">▣ M20–M30 • Hücum &amp; Purple</span>
                <h3 class="font-bold text-lg">Red Team və Capstone</h3>
                <p class="text-sm text-muted">Canlı SQLi/IDOR/XSS/SSRF veb labları, Privesc, AD, DevSecOps və hesabat.</p>
            </div>
            <p class="text-xs text-muted font-mono">31 dərs • İrəli → Peşəkar</p>
        </article>
    </div>
</section>

{{-- Tool Entry Points (max 3 columns desktop, 1 column mobile) --}}
<section>
    <p class="eyebrow mb-1">Alətlər</p>
    <h2 class="text-xl sm:text-2xl font-bold mb-5">Praktiki Alətlər (Tool Entry Points)</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <article class="surface card-hover p-6 space-y-2">
            <span class="pill">✓ Aktiv • Terminal</span>
            <h3 class="font-bold text-base">İzolyasiyalı Lab Terminalı</h3>
            <p class="text-sm text-muted">Brauzer içi <code>xterm.js</code> sessiyası, TTL sayğacı və avtomatik <code>verify.py</code>.</p>
        </article>
        <article class="surface card-hover p-6 space-y-2">
            <span class="pill">✓ Aktiv • CTF</span>
            <h3 class="font-bold text-base">Dinamik HMAC CTF</h3>
            <p class="text-sm text-muted">91 tapşırıq, ipucu sistemi, writeup təsdiqi, nişanlar və canlı reytinq.</p>
        </article>
        <article class="surface card-hover p-6 space-y-2">
            <span class="pill">✓ Aktiv • Hesabat &amp; Sertifikat</span>
            <h3 class="font-bold text-base">Lüğət, Təkrar &amp; PDF</h3>
            <p class="text-sm text-muted">{{ $termCount }} texniki termin, aralıqlı təkrar, canlı Markdown hesabat və HMAC sertifikat.</p>
        </article>
    </div>
</section>
@endsection

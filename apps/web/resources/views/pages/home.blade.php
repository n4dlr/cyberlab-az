@extends('layouts.app')
@section('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')

@section('content')
<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center mb-10">
    <div class="lg:col-span-7 space-y-5">
        <span class="pill">
            <span class="w-1.5 h-1.5 rounded-full" style="background: var(--accent);"></span>
            0-dan Peşəkar Səviyyəyə • Red, Blue &amp; Purple Team
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
            Azərbaycan dilində <span style="color: var(--accent);">praktiki</span> Kibertəhlükəsizlik və CTF Platforması
        </h1>
        <p class="text-sm sm:text-base text-muted max-w-2xl">
            Hər mövzuda sadə izah, gündəlik həyatdan bənzətmə, izolyasiyalı Docker laboratoriyası (<code>xterm.js</code>), canlı zəif veb hədəflər, aralıqlı təkrar və dinamik HMAC flag sistemi.
        </p>
        <div class="flex flex-wrap gap-3 pt-1">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary text-sm">Şəxsi panelə keç</a>
                <a href="{{ route('roadmap') }}" class="btn-secondary text-sm">Yol xəritəsi (Roadmap)</a>
                <a href="{{ route('challenges.index') }}" class="btn-secondary text-sm">CTF Kataloqu</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary text-sm">Öyrənməyə başla</a>
                <a href="{{ route('login') }}" class="btn-secondary text-sm">Giriş</a>
            @endauth
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="terminal-mock rounded-2xl overflow-hidden font-mono text-xs text-slate-200">
            <div class="flex items-center gap-1.5 px-4 py-2.5 border-b" style="border-color: rgba(148,163,184,0.16); background: rgba(15,23,42,0.9);">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span class="ml-2 text-slate-400">student@cyberlab-m21-l02 — isolated</span>
            </div>
            <div class="p-4 space-y-2 leading-relaxed">
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~/workspace</span>$ curl -s "http://127.0.0.1:8088/health"</p>
                <p class="text-slate-400">{"status": "ok"}</p>
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~/workspace</span>$ python3 verify.py</p>
                <p class="text-emerald-400 font-semibold">PASS: Live SQL Injection yoxlamasi ugurla kecdi!</p>
                <p class="pt-1 text-sky-300">Dinamik Flag: CYBERLAB{ctf-m21-l02_••••••••••••}</p>
            </div>
        </div>
    </div>
</section>

<section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-10">
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Mövcud dərslər</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1">{{ $lessonCount }}</p>
    </div>
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Təlim modulu</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1">16</p>
    </div>
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Lüğət terminləri</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1">{{ $termCount }}</p>
    </div>
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">İzolyasiya</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1" style="color: var(--success);">100%</p>
    </div>
</section>

<section class="mb-10">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">4 Təlim İstiqaməti (Tracks)</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="surface card-hover rounded-xl p-5 space-y-2">
            <span class="pill">M00–M05</span>
            <h3 class="font-bold text-base">Baza Təlim Yolu</h3>
            <p class="text-xs text-muted">Kompüter, Linux, Şəbəkə, Windows, Bash/Python/SQL/C və kriptoqrafiya əsasları.</p>
        </article>
        <article class="surface card-hover rounded-xl p-5 space-y-2">
            <span class="pill" style="color: #38bdf8;">M10–M14</span>
            <h3 class="font-bold text-base">Blue Team (Müdafiə)</h3>
            <p class="text-xs text-muted">SOC, Wazuh, Sigma, YARA, Suricata, Incident Response, forensika və hardening.</p>
        </article>
        <article class="surface card-hover rounded-xl p-5 space-y-2">
            <span class="pill" style="color: var(--danger); border-color: rgba(244,63,94,0.3); background: rgba(244,63,94,0.1);">M20–M23</span>
            <h3 class="font-bold text-base">Red Team (Etik Həkinq)</h3>
            <p class="text-xs text-muted">Recon, SQLi/XSS/IDOR/SSRF canlı veb labları, Privesc, AD, Cloud və hesabat.</p>
        </article>
        <article class="surface card-hover rounded-xl p-5 space-y-2">
            <span class="pill" style="color: var(--success); border-color: rgba(16,185,129,0.3); background: rgba(16,185,129,0.1);">M30</span>
            <h3 class="font-bold text-base">Purple &amp; Capstone</h3>
            <p class="text-xs text-muted">Atomic emulation, Zero Trust, DevSecOps, ISO/NIST və yekun capstone layihəsi.</p>
        </article>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <article class="surface card-hover rounded-xl p-5 space-y-2">
        <h2 class="font-bold text-base">Bir ekranda bir ideya</h2>
        <p class="text-sm text-muted">Qısa bölmələr, qaldığınız yerdən davam, qeydlər, əlfəcinlər və kod bloklarında bir-klik kopyalama.</p>
    </article>
    <article class="surface card-hover rounded-xl p-5 space-y-2">
        <h2 class="font-bold text-base">İzolyasiyalı Laboratoriyalar</h2>
        <p class="text-sm text-muted">İnternetsiz <code>internal</code> Docker şəbəkəsi, <code>cap_drop: ALL</code>, avtomatik TTL təmizliyi və <code>xterm.js</code> terminalı.</p>
    </article>
    <article class="surface card-hover rounded-xl p-5 space-y-2">
        <h2 class="font-bold text-base">Dinamik HMAC CTF &amp; Sertifikat</h2>
        <p class="text-sm text-muted">Hər istifadəçiyə unikal flag, ipucu sistemi, leaderboard, komanda yarışları və təsdiq kodlu sertifikat.</p>
    </article>
</section>
@endsection

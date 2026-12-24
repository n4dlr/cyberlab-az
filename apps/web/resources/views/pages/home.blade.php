@extends('layouts.app')
@section('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')

@section('content')
{{-- Hero: single H1, single primary CTA, no carousel --}}
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-10">
    <div class="lg:col-span-7 space-y-5">
        <span class="pill">
            <span aria-hidden="true">◆</span> 0-dan Peşəkar Səviyyəyə
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
            Azərbaycan dilində praktiki <span style="color: var(--accent);">Kibertəhlükəsizlik</span> və CTF Platforması
        </h1>
        <p class="text-base text-muted reading-measure">
            Qısa bölmələr, izolyasiyalı Docker laboratoriyaları (<code>xterm.js</code>), canlı zəif veb hədəflər və dinamik HMAC flag sistemi.
        </p>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary text-sm">Şəxsi panelə keç →</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary text-sm">Öyrənməyə başla →</a>
            @endauth
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="terminal-mock overflow-hidden font-mono text-xs text-slate-200">
            <div class="flex items-center gap-2 px-4 py-2 border-b" style="border-color: var(--border-color); background: #111822;">
                <span aria-hidden="true">●</span>
                <span class="text-slate-400">student@cyberlab-m21-l02 — isolated</span>
            </div>
            <div class="p-4 space-y-2 leading-relaxed">
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~</span>$ curl -s http://127.0.0.1:8088/health</p>
                <p class="text-slate-400">{"status": "ok"}</p>
                <p><span class="text-emerald-400">student@lab</span>:<span class="text-sky-400">~</span>$ python3 verify.py</p>
                <p class="text-emerald-400 font-semibold">✓ PASS: Live SQL Injection verified</p>
            </div>
        </div>
    </div>
</section>

{{-- Learning Content vs Tool Entry Points (max 3 columns desktop, 1 column mobile) --}}
<section class="mb-8">
    <h2 class="text-xl font-bold mb-4">Öyrənmə Modulları (Learning Content)</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <article class="surface card-hover p-5 flex flex-col justify-between gap-3">
            <div>
                <span class="pill mb-2">▣ M00–M05 • Baza</span>
                <h3 class="font-bold text-lg">Təməl və Sistemlər</h3>
                <p class="text-sm text-muted mt-1">Linux, Şəbəkə, Windows, proqramlaşdırma və kriptoqrafiya əsasları ({{ $lessonCount }} ümumi dərs).</p>
            </div>
        </article>
        <article class="surface card-hover p-5 flex flex-col justify-between gap-3">
            <div>
                <span class="pill mb-2">▣ M10–M14 • Müdafiə</span>
                <h3 class="font-bold text-lg">Blue Team və SOC</h3>
                <p class="text-sm text-muted mt-1">Log analizi, Wazuh, Sigma, YARA, Suricata, Incident Response və forensika.</p>
            </div>
        </article>
        <article class="surface card-hover p-5 flex flex-col justify-between gap-3">
            <div>
                <span class="pill mb-2" style="color: var(--danger); border-color: rgba(251,113,133,0.4); background: rgba(251,113,133,0.1);">▣ M20–M30 • Hücum &amp; Purple</span>
                <h3 class="font-bold text-lg">Red Team və Capstone</h3>
                <p class="text-sm text-muted mt-1">Canlı SQLi/IDOR/XSS/SSRF veb labları, Privesc, AD, DevSecOps və hesabat.</p>
            </div>
        </article>
    </div>
</section>

<section>
    <h2 class="text-xl font-bold mb-4">Praktiki Alətlər (Tool Entry Points)</h2>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <article class="surface card-hover p-5">
            <span class="pill mb-2">✓ Aktiv • Terminal</span>
            <h3 class="font-bold text-base">İzolyasiyalı Lab Terminalı</h3>
            <p class="text-sm text-muted mt-1">İnternetsiz Docker konteyneri və brauzer içi <code>xterm.js</code> sessiyası.</p>
        </article>
        <article class="surface card-hover p-5">
            <span class="pill mb-2">✓ Aktiv • CTF</span>
            <h3 class="font-bold text-base">Dinamik HMAC CTF</h3>
            <p class="text-sm text-muted mt-1">Hər istifadəçiyə unikal flag, ipucu sistemi və canlı reytinq cədvəli.</p>
        </article>
        <article class="surface card-hover p-5">
            <span class="pill mb-2">✓ Aktiv • Lüğət ({{ $termCount }})</span>
            <h3 class="font-bold text-base">Cheat Sheets &amp; Təkrar</h3>
            <p class="text-sm text-muted mt-1">İngilis texniki terminlərin izahı və aralıqlı təkrar kartları.</p>
        </article>
    </div>
</section>
@endsection

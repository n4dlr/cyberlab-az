@extends('layouts.app')
@section('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')

@section('content')
<section class="surface rounded-2xl p-6 sm:p-10 mb-6">
    <p class="text-xs uppercase tracking-wider font-semibold mb-2" style="color: var(--accent);">
        0-dan Peşəkar Səviyyəyə (Red &amp; Blue Team)
    </p>
    <h1 class="text-2xl sm:text-4xl font-bold mb-4">
        Azərbaycan dilində addım-addım Kibertəhlükəsizlik və CTF Platforması
    </h1>
    <p class="text-sm sm:text-base text-muted max-w-2xl mb-6">
        Hər mövzuda sadə izah, gündəlik həyatdan bənzətmə, praktiki laboratoriya (Lab), test (Quiz), aralıqlı təkrar (Spaced Repetition) və CTF tapşırıqları.
    </p>
    <div class="flex flex-wrap gap-3">
        @auth
            <a href="{{ route('dashboard') }}" class="btn-primary">Şəxsi panelə keç</a>
            <a href="{{ route('roadmap') }}" class="btn-secondary">Yol xəritəsi (Roadmap)</a>
        @else
            <a href="{{ route('register') }}" class="btn-primary">Öyrənməyə başla</a>
            <a href="{{ route('login') }}" class="btn-secondary">Giriş</a>
        @endauth
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <article class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-1">Bir ekranda bir ideya</h2>
        <p class="text-sm text-muted">Qısa bölmələr, qaldığınız yerdən davam, qeydlər və əlfəcinlər.</p>
    </article>
    <article class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-1">Mövcud dərslər: {{ $lessonCount }}</h2>
        <p class="text-sm text-muted">Kompüter əsaslarından Purple Team-ə qədər strukturlaşdırılmış yol.</p>
    </article>
    <article class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-1">Lüğət terminləri: {{ $termCount }}</h2>
        <p class="text-sm text-muted">Azərbaycan dilində izah və mötərizədə ingilis texniki terminləri.</p>
    </article>
</section>
@endsection

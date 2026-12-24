@extends('layouts.app')
@section('title', 'Şəxsi Panel (Dashboard) — CyberLab AZ')

@section('content')
@php
    $pct = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
@endphp

<div class="surface rounded-2xl p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <span class="pill mb-2">{{ strtoupper(auth()->user()->role) }}</span>
        <h1 class="text-2xl sm:text-3xl font-bold">Salam, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-muted mt-1">Qaldığınız yerdən davam edin və ya yeni CTF tapşırığı seçin.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('placement.show') }}" class="btn-secondary text-xs sm:text-sm">İlkin səviyyə testi</a>
        <a href="{{ route('challenges.index') }}" class="btn-primary text-xs sm:text-sm">CTF Kataloqu</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="surface card-hover rounded-xl p-5">
        <div class="flex items-center justify-between text-xs text-muted">
            <span>Tamamlanan dərslər</span>
            <span class="font-semibold" style="color: var(--accent);">{{ $pct }}%</span>
        </div>
        <p class="text-2xl sm:text-3xl font-bold mt-1">{{ $completedCount }} / {{ $totalLessons }}</p>
        <div class="w-full h-1.5 rounded-full overflow-hidden elevated mt-3">
            <div class="h-full rounded-full" style="width: {{ $pct }}%; background: linear-gradient(90deg, var(--accent), var(--accent-2));"></div>
        </div>
    </div>
    <div class="surface card-hover rounded-xl p-5">
        <p class="text-xs text-muted">Təkrar gözləyən kartlar (Review Due)</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1">{{ $dueReviews }}</p>
        <a href="{{ route('review') }}" class="text-xs hover:underline mt-2 inline-block" style="color: var(--accent);">Təkrara keç →</a>
    </div>
    <div class="surface card-hover rounded-xl p-5">
        <p class="text-xs text-muted">Toplanmış təcrübə (XP)</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1">{{ $xp }} XP</p>
        <a href="{{ route('leaderboard') }}" class="text-xs hover:underline mt-2 inline-block" style="color: var(--accent);">Reytinqə bax →</a>
    </div>
</div>

@if($nextLesson)
    <section class="surface rounded-2xl p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider" style="color: var(--accent);">Növbəti tövsiyə olunan dərs</p>
            <h2 class="font-bold text-lg sm:text-xl mt-1">{{ $nextLesson->code }} — {{ $nextLesson->title }}</h2>
            <p class="text-xs text-muted mt-1">Təxmini müddət: {{ $nextLesson->est_minutes }} dəq • Çətinlik: {{ $nextLesson->difficulty }}/5</p>
        </div>
        <a href="{{ route('lessons.show', $nextLesson->slug) }}" class="btn-primary text-sm shrink-0">Dərsə davam et →</a>
    </section>
@else
    <section class="surface rounded-xl p-5 text-sm text-muted mb-6">
        Hələ dərs import edilməyib. Admin panelindən məzmunu import edin.
    </section>
@endif

<section>
    <h2 class="text-sm font-bold uppercase tracking-wider text-muted mb-3">Sürətli Keçidlər</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <a href="{{ route('roadmap') }}" class="surface card-hover rounded-xl p-4 text-sm font-semibold">Yol Xəritəsi →</a>
        <a href="{{ route('reports.index') }}" class="surface card-hover rounded-xl p-4 text-sm font-semibold">Hesabat Redaktoru →</a>
        <a href="{{ route('teams.index') }}" class="surface card-hover rounded-xl p-4 text-sm font-semibold">Komandalar →</a>
        <a href="{{ route('certificate.show') }}" class="surface card-hover rounded-xl p-4 text-sm font-semibold">Sertifikat (PDF) →</a>
    </div>
</section>
@endsection

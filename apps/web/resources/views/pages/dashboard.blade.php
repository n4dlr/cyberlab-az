@extends('layouts.app')
@section('title', 'Şəxsi Panel (Dashboard) — CyberLab AZ')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Salam, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-muted">Rol: {{ auth()->user()->role }} | Qaldığınız yerdən davam edin.</p>
    </div>
    <a href="{{ route('placement.show') }}" class="btn-secondary text-sm">İlkin səviyyə testi (Placement Test)</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Tamamlanan dərslər</p>
        <p class="text-2xl font-bold mt-1">{{ $completedCount }} / {{ $totalLessons }}</p>
    </div>
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Təkrar gözləyən kartlar (Review Due)</p>
        <p class="text-2xl font-bold mt-1">{{ $dueReviews }}</p>
    </div>
    <div class="surface rounded-xl p-4">
        <p class="text-xs text-muted">Toplanmış təcrübə (XP)</p>
        <p class="text-2xl font-bold mt-1">{{ $xp }} XP</p>
    </div>
</div>

@if($nextLesson)
    <section class="surface rounded-xl p-5 mb-6">
        <h2 class="font-bold text-lg mb-1">Növbəti tövsiyə olunan dərs</h2>
        <p class="text-sm text-muted mb-3">{{ $nextLesson->code }} — {{ $nextLesson->title }} ({{ $nextLesson->est_minutes }} dəq)</p>
        <a href="{{ route('lessons.show', $nextLesson->slug) }}" class="btn-primary text-sm">Dərsə davam et</a>
    </section>
@else
    <section class="surface rounded-xl p-5 text-sm text-muted">
        Hələ dərs import edilməyib. Admin panelindən məzmunu import edin.
    </section>
@endif
@endsection

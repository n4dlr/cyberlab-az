@extends('layouts.app')
@section('title', 'Komandalar və CTF Yarışları — CyberLab AZ')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">Komandalar və CTF Yarışları (Teams & Events)</h1>
    <p class="text-sm text-muted mt-1">Komanda yaradın, dəvət kodu ilə qoşulun və aktiv CTF tədbirlərini izləyin.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Yeni Komanda Yarat</h2>
        <form action="{{ route('teams.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2">
            @csrf
            <label for="team-name" class="sr-only">Komanda adı</label>
            <input id="team-name" name="name" type="text" required minlength="3" maxlength="80"
                   placeholder="Məs: Baku Blue Defenders" class="elevated px-3 py-2 rounded-lg text-sm flex-1">
            <button type="submit" class="btn-primary text-sm">Yarat</button>
        </form>
    </section>

    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Dəvət Kodu ilə Qoşul</h2>
        <form action="{{ route('teams.join') }}" method="POST" class="flex flex-col sm:flex-row gap-2">
            @csrf
            <label for="invite-code" class="sr-only">Dəvət kodu</label>
            <input id="invite-code" name="invite_code" type="text" required minlength="6" maxlength="32"
                   placeholder="10 simvollu dəvət kodu" class="elevated px-3 py-2 rounded-lg text-sm font-mono flex-1">
            <button type="submit" class="btn-secondary text-sm">Qoşul</button>
        </form>
    </section>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Komandalarım ({{ $myTeams->count() }})</h2>
        @forelse($myTeams as $t)
            <div class="elevated rounded-lg p-3 mb-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold">{{ $t->name }}</span>
                    <span class="text-xs text-muted">{{ $t->users->count() }} üzv</span>
                </div>
                <p class="text-xs text-muted mt-1">
                    Üzvlər: {{ $t->users->pluck('name')->join(', ') }}
                </p>
            </div>
        @empty
            <p class="text-sm text-muted">Hələ heç bir komandaya üzv deyilsiniz.</p>
        @endforelse
    </section>

    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">CTF Yarışları (Events)</h2>
        @forelse($events as $ev)
            <div class="elevated rounded-lg p-3 mb-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="font-bold">{{ $ev->title }}</span>
                    <span class="text-xs text-muted">{{ $ev->challenges_count }} tapşırıq</span>
                </div>
                <p class="text-xs text-muted mt-1">
                    {{ $ev->starts_at?->format('Y-m-d H:i') }} — {{ $ev->ends_at?->format('Y-m-d H:i') }} ({{ $ev->scoring_mode }})
                </p>
            </div>
        @empty
            <p class="text-sm text-muted">Hazırda aktiv CTF yarışı yoxdur.</p>
        @endforelse
    </section>
</div>
@endsection

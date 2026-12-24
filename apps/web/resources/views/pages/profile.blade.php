@extends('layouts.app')
@section('title', 'Profil və Nişanlar (Profile & Badges) — CyberLab AZ')

@section('content')
<h1 class="text-2xl font-bold mb-4">Profil və Nişanlar</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <section class="surface rounded-xl p-5 space-y-4">
        <h2 class="font-bold text-lg">İstifadəçi məlumatları</h2>
        <p class="text-sm"><strong>Ad:</strong> {{ $user->name }}</p>
        <p class="text-sm"><strong>E-poçt:</strong> {{ $user->email }}</p>
        <p class="text-sm"><strong>Rol:</strong> {{ $user->role }} | <strong>XP:</strong> {{ $xp }}</p>
        <p class="text-sm"><strong>2FA:</strong> {{ $user->hasTwoFactorEnabled() ? 'Aktivdir' : 'Deaktivdir' }}</p>

        <div class="flex flex-wrap gap-2">
            @if(! $user->hasTwoFactorEnabled())
                <a href="{{ route('2fa.setup.view') }}" class="btn-primary text-xs">2FA aktivləşdir</a>
            @endif
            <a href="{{ route('certificate.show') }}" class="btn-secondary text-xs">Sertifikat (PDF)</a>
        </div>

        <form action="{{ route('profile.preferences') }}" method="POST" class="space-y-3 pt-3 border-t" style="border-color: var(--border-color);">
            @csrf
            <div>
                <label for="pref-name" class="block text-xs font-medium mb-1">Görünən ad</label>
                <input id="pref-name" name="name" value="{{ $user->name }}" class="elevated w-full rounded px-3 py-1.5 text-sm">
            </div>
            <div>
                <label for="pref-theme" class="block text-xs font-medium mb-1">İnterfeys teması (Theme)</label>
                <select id="pref-theme" name="theme" class="elevated w-full rounded px-3 py-1.5 text-sm">
                    <option value="dark" @selected($user->theme === 'dark')>Qaranlıq (Dark)</option>
                    <option value="light" @selected($user->theme === 'light')>Açıq (Light)</option>
                </select>
            </div>
            <button type="submit" class="btn-secondary text-xs">Yadda saxla</button>
        </form>
    </section>

    <section class="surface rounded-xl p-5 space-y-4">
        <h2 class="font-bold text-lg">Nişanlar (Badges) və Aktiv Sessiyalar</h2>
        <div class="text-sm text-muted">
            @forelse($user->badges as $badge)
                <span class="elevated inline-block px-2.5 py-1 rounded text-xs mr-1 mb-1">{{ $badge->title }}</span>
            @empty
                <p>Hələ nişan qazanılmayıb.</p>
            @endforelse
        </div>
        <div class="pt-3 border-t text-xs text-muted space-y-2" style="border-color: var(--border-color);">
            <p class="font-semibold text-sm">Son cihaz sessiyaları ({{ $sessions->count() }})</p>
            @foreach($sessions as $s)
                <div class="elevated rounded p-2">
                    IP: {{ $s->ip ?? 'naməlum' }} • Bitmə: {{ $s->expires_at->format('Y-m-d H:i') }}
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

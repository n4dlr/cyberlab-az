@extends('layouts.app')
@section('title', 'Reytinq (Leaderboard) — CyberLab AZ')

@section('content')
<div class="mb-6">
    <p class="eyebrow mb-1">Rəqabət &amp; Nəticələr</p>
    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Reytinq Cədvəli (Leaderboard)</h1>
    <p class="text-sm text-muted mt-1">Toplanan XP və həll edilmiş CTF tapşırıqları üzrə ilk 50 iştirakçı.</p>
</div>

<div class="surface overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b text-xs text-muted uppercase tracking-wider" style="border-color: var(--border-color); background: var(--bg-elevated);">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">İştirakçı</th>
                <th class="px-4 py-3 hidden sm:table-cell">Rol</th>
                <th class="px-4 py-3 text-right">Həll edilən CTF</th>
                <th class="px-4 py-3 text-right">Ümumi XP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $row)
                @php
                    $rankStyle = match ($row['rank']) {
                        1 => 'background: rgba(251,191,36,0.18); color: #fbbf24; border: 1px solid rgba(251,191,36,0.45);',
                        2 => 'background: rgba(148,163,184,0.18); color: #cbd5e1; border: 1px solid rgba(148,163,184,0.45);',
                        3 => 'background: rgba(251,146,60,0.18); color: #fb923c; border: 1px solid rgba(251,146,60,0.45);',
                        default => 'background: var(--bg-elevated); color: var(--text-muted); border: 1px solid var(--border-color);',
                    };
                @endphp
                <tr class="border-b last:border-0 transition" style="border-color: var(--border-color);">
                    <td class="px-4 py-3">
                        <span class="rank-badge" style="{{ $rankStyle }}">{{ $row['rank'] }}</span>
                    </td>
                    <td class="px-4 py-3 font-semibold">{{ $row['name'] }}</td>
                    <td class="px-4 py-3 text-xs text-muted hidden sm:table-cell">{{ $row['role'] }}</td>
                    <td class="px-4 py-3 text-right stat-value">{{ $row['solves'] }}</td>
                    <td class="px-4 py-3 text-right font-bold stat-value" style="color: var(--accent);">{{ $row['total_xp'] }} XP</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-muted">Hələ reytinq məlumatı yoxdur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

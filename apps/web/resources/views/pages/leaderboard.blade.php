@extends('layouts.app')
@section('title', 'Reytinq (Leaderboard) — CyberLab AZ')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">Reytinq Cədvəli (Leaderboard)</h1>
    <p class="text-sm text-muted mt-1">Toplanan XP və həll edilmiş CTF tapşırıqları üzrə ilk 50 iştirakçı.</p>
</div>

<div class="surface rounded-xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="border-b text-xs text-muted uppercase" style="border-color: var(--border-color);">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">İştirakçı</th>
                <th class="px-4 py-3">Rol</th>
                <th class="px-4 py-3 text-right">Həll edilən CTF</th>
                <th class="px-4 py-3 text-right">Ümumi XP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $row)
                <tr class="border-b last:border-0" style="border-color: var(--border-color);">
                    <td class="px-4 py-3 font-mono font-bold">{{ $row['rank'] }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row['name'] }}</td>
                    <td class="px-4 py-3 text-xs text-muted">{{ $row['role'] }}</td>
                    <td class="px-4 py-3 text-right">{{ $row['solves'] }}</td>
                    <td class="px-4 py-3 text-right font-bold">{{ $row['total_xp'] }} XP</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-muted">Hələ reytinq məlumatı yoxdur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

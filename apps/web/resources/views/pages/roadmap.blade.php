@extends('layouts.app')
@section('title', 'Yol Xəritəsi (Roadmap) — CyberLab AZ')

@section('content')
@php
    $totalLessonsAll = 0;
    $completedAll = 0;
    foreach ($tracks as $t) {
        foreach ($t['modules'] as $m) {
            foreach ($m['lessons'] as $l) {
                $totalLessonsAll++;
                if ($l['state'] === 'completed') $completedAll++;
            }
        }
    }
    $overallPct = $totalLessonsAll > 0 ? round(($completedAll / $totalLessonsAll) * 100) : 0;
@endphp

<div class="surface p-5 sm:p-6 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <p class="eyebrow mb-1">Kurikulum • 16 Modul</p>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Təlim Yol Xəritəsi (Roadmap)</h1>
        <p class="text-sm text-muted mt-1">İlkin tələbləri tamamladıqca növbəti dərslər və praktiki lablar avtomatik açılır.</p>
    </div>
    <div class="min-w-[220px]">
        <div class="flex justify-between text-xs mb-1.5">
            <span class="text-muted">Ümumi Proqres</span>
            <span class="font-bold stat-value">{{ $completedAll }} / {{ $totalLessonsAll }} ({{ $overallPct }}%)</span>
        </div>
        <div class="w-full h-2 rounded-full overflow-hidden elevated">
            <div class="h-full rounded-full transition-all" style="width: {{ $overallPct }}%; background: var(--accent);"></div>
        </div>
    </div>
</div>

@forelse($tracks as $track)
    <section class="mb-10">
        <div class="mb-4 pb-2 border-b" style="border-color: var(--border-color);">
            <h2 class="text-lg sm:text-xl font-bold">{{ $track['title'] }}</h2>
            <p class="text-xs sm:text-sm text-muted mt-0.5">{{ $track['description'] }}</p>
        </div>

        <div class="space-y-4">
            @foreach($track['modules'] as $module)
                @php
                    $modTotal = count($module['lessons']);
                    $modDone = collect($module['lessons'])->where('state', 'completed')->count();
                    $modPct = $modTotal > 0 ? round(($modDone / $modTotal) * 100) : 0;
                    $hasUnlocked = collect($module['lessons'])->contains('unlocked', true);
                @endphp
                <div class="surface overflow-hidden">
                    <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 border-b" style="border-color: var(--border-color); background: rgba(255,255,255,0.015);">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-xs font-bold px-2 py-1 elevated" style="color: {{ $hasUnlocked ? 'var(--accent)' : 'var(--text-muted)' }};">
                                {{ $module['code'] }}
                            </span>
                            <div>
                                <h3 class="font-semibold text-sm sm:text-base leading-tight">{{ $module['title'] }}</h3>
                                <p class="text-[11px] text-muted mt-0.5">Phase {{ $module['phase'] }} • {{ $modTotal }} dərs</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="text-muted stat-value">{{ $modDone }}/{{ $modTotal }} ({{ $modPct }}%)</span>
                            <div class="hidden sm:block w-24 h-1.5 rounded-full overflow-hidden elevated">
                                <div class="h-full rounded-full" style="width: {{ $modPct }}%; background: {{ $modPct === 100 ? 'var(--success)' : 'var(--accent)' }};"></div>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y" style="--tw-divide-opacity: 1; border-color: var(--border-color);">
                        @foreach($module['lessons'] as $lesson)
                            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition"
                                 style="border-color: var(--border-color); {{ ! $lesson['unlocked'] ? 'opacity: 0.72;' : '' }}">
                                <div class="flex items-start sm:items-center gap-3 min-w-0">
                                    <span class="mt-0.5 sm:mt-0 text-sm shrink-0" aria-hidden="true"
                                          style="color: {{ $lesson['state'] === 'completed' ? 'var(--success)' : ($lesson['unlocked'] ? 'var(--accent)' : 'var(--text-muted)') }};">
                                        @if($lesson['state'] === 'completed')
                                            ✓
                                        @elseif($lesson['unlocked'])
                                            ●
                                        @else
                                            ○
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium text-sm truncate">{{ $lesson['title'] }}</p>
                                        <p class="text-xs text-muted font-mono mt-0.5">
                                            {{ $lesson['code'] }} • {{ $lesson['est_minutes'] }} dəq • Çətinlik {{ $lesson['difficulty'] }}/5
                                        </p>
                                    </div>
                                </div>

                                <div class="shrink-0 flex items-center gap-2 pl-6 sm:pl-0">
                                    @if($lesson['state'] === 'completed')
                                        <a href="{{ route('lessons.show', $lesson['slug']) }}" class="btn-secondary text-xs min-h-[34px] px-3">
                                            Təkrar bax
                                        </a>
                                    @elseif($lesson['unlocked'])
                                        <a href="{{ route('lessons.show', $lesson['slug']) }}" class="btn-primary text-xs min-h-[34px] px-3.5">
                                            Dərsi aç →
                                        </a>
                                    @else
                                        <span class="text-xs text-muted font-mono whitespace-nowrap">
                                            🔒 Əvvəl: {{ collect($lesson['prerequisites'])->implode(', ') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@empty
    <div class="surface p-6 text-sm text-muted">
        Yol xəritəsi hələ boşdur.
    </div>
@endforelse
@endsection

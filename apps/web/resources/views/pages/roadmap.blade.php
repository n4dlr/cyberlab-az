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

<div class="surface rounded-xl p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold">Təlim Yol Xəritəsi (Roadmap)</h1>
        <p class="text-sm text-muted mt-1">İlkin tələbləri tamamladıqca növbəti dərslər və lablar açılır.</p>
    </div>
    <div class="min-w-[200px]">
        <div class="flex justify-between text-xs mb-1">
            <span class="text-muted">Ümumi Proqres</span>
            <span class="font-bold">{{ $completedAll }} / {{ $totalLessonsAll }} ({{ $overallPct }}%)</span>
        </div>
        <div class="w-full h-2.5 rounded-full overflow-hidden elevated">
            <div class="h-full rounded-full transition-all" style="width: {{ $overallPct }}%; background: var(--accent);"></div>
        </div>
    </div>
</div>

@forelse($tracks as $track)
    <section class="mb-8">
        <h2 class="text-xl font-bold mb-1">{{ $track['title'] }}</h2>
        <p class="text-sm text-muted mb-4">{{ $track['description'] }}</p>

        @foreach($track['modules'] as $module)
            @php
                $modTotal = count($module['lessons']);
                $modDone = collect($module['lessons'])->where('state', 'completed')->count();
                $modPct = $modTotal > 0 ? round(($modDone / $modTotal) * 100) : 0;
            @endphp
            <div class="surface rounded-xl p-4 mb-4">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <h3 class="font-bold text-base">{{ $module['code'] }}: {{ $module['title'] }}</h3>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-muted">{{ $modDone }}/{{ $modTotal }} ({{ $modPct }}%)</span>
                        <span class="elevated px-2 py-0.5 rounded">Phase {{ $module['phase'] }}</span>
                    </div>
                </div>
                <div class="w-full h-1.5 rounded-full overflow-hidden elevated mb-3">
                    <div class="h-full rounded-full transition-all" style="width: {{ $modPct }}%; background: {{ $modPct === 100 ? 'var(--success)' : 'var(--accent)' }};"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($module['lessons'] as $lesson)
                        <div class="elevated rounded-lg p-3 flex flex-col justify-between gap-2">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-muted mb-1">
                                    <span class="font-mono">{{ $lesson['code'] }} • {{ $lesson['est_minutes'] }} dəq</span>
                                    <span class="font-semibold" style="color: {{ $lesson['state'] === 'completed' ? 'var(--success)' : ($lesson['unlocked'] ? 'var(--accent)' : 'var(--text-muted)') }};">
                                        @if($lesson['state'] === 'completed')
                                            ✓ Tamamlandı
                                        @elseif($lesson['unlocked'])
                                            Açıqdır
                                        @else
                                            Kilidli
                                        @endif
                                    </span>
                                </div>
                                <p class="font-semibold text-sm">{{ $lesson['title'] }}</p>
                            </div>
                            <div>
                                @if($lesson['unlocked'])
                                    <a href="{{ route('lessons.show', $lesson['slug']) }}" class="btn-primary text-xs w-full">Dərsi aç</a>
                                @else
                                    <span class="btn-secondary text-xs w-full opacity-60 cursor-not-allowed">
                                        Əvvəl: {{ collect($lesson['prerequisites'])->implode(', ') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
@empty
    <div class="surface rounded-xl p-6 text-sm text-muted">
        Yol xəritəsi hələ boşdur.
    </div>
@endforelse
@endsection

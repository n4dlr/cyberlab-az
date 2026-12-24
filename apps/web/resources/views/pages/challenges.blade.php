@extends('layouts.app')
@section('title', 'CTF Kataloqu — CyberLab AZ')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold">CTF Kataloqu (Challenges)</h1>
        <p class="text-sm text-muted mt-1">Hər istifadəçi üçün dinamik HMAC imzalı flaglar. İpucu açıldıqda XP endirimi tətbiq edilir.</p>
    </div>
    <div class="flex gap-3">
        <div class="surface px-4 py-2 text-center">
            <div class="text-xs text-muted">Sizin XP</div>
            <div class="text-lg font-bold">{{ $totalXp }}</div>
        </div>
        <div class="surface px-4 py-2 text-center">
            <div class="text-xs text-muted">Həll edilən</div>
            <div class="text-lg font-bold">{{ $userSolves }} / {{ $challenges->count() }}</div>
        </div>
    </div>
</div>

{{-- Sticky Filter Bar on scroll --}}
<div class="surface sticky top-16 z-30 p-3 mb-5 space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
        <input id="ctf-search" type="search" placeholder="Kod, ad və ya kateqoriya axtar..."
               class="elevated px-3 text-sm sm:col-span-2">
        <select id="ctf-difficulty" class="elevated px-3 text-sm">
            <option value="">Bütün çətinliklər</option>
            @for($d = 1; $d <= 5; $d++)
                <option value="{{ $d }}">Çətinlik: {{ $d }}/5</option>
            @endfor
        </select>
        <select id="ctf-status" class="elevated px-3 text-sm">
            <option value="">Bütün statuslar</option>
            <option value="unsolved">Həll edilməyib</option>
            <option value="solved">Həll edilib</option>
        </select>
    </div>

    @if($categories->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('challenges.index') }}" class="{{ $category === '' ? 'btn-primary' : 'btn-secondary' }} text-xs px-3 min-h-[36px]">Hamısı</a>
            @foreach($categories as $cat)
                <a href="{{ route('challenges.index', ['category' => $cat]) }}" class="{{ $category === $cat ? 'btn-primary' : 'btn-secondary' }} text-xs px-3 min-h-[36px]">{{ $cat }}</a>
            @endforeach
            <span class="text-xs text-muted ml-auto">Göstərilir: <strong id="ctf-visible-count">{{ $challenges->count() }}</strong></span>
        </div>
    @endif
</div>

@if($challenges->isEmpty())
    <div class="surface p-8 text-center text-muted">
        Bu kateqoriya üzrə hələ CTF tapşırığı yoxdur.
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($challenges as $c)
            @php $isSolved = in_array($c->id, $solvedIds, true); @endphp
            <a href="{{ route('challenges.show', $c->slug) }}"
               data-ctf-card="1"
               data-difficulty="{{ $c->difficulty }}"
               data-solved="{{ $isSolved ? '1' : '0' }}"
               data-search="{{ ($c->lesson?->code ?? '').' '.($c->lesson?->title ?? '').' '.$c->slug.' '.$c->category }}"
               class="surface card-hover p-4 flex flex-col justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs mb-2">
                        <span class="elevated px-2 py-0.5 font-mono">{{ $c->lesson?->code ?? 'CTF' }}</span>
                        <span class="elevated px-2 py-0.5">{{ $c->category }}</span>
                        @if($isSolved)
                            <span class="pill" style="color: var(--success); border-color: rgba(52,211,153,0.45); background: rgba(52,211,153,0.12);">✓ Həll edilib</span>
                        @else
                            <span class="elevated px-2 py-0.5 text-muted">○ Açıqdır</span>
                        @endif
                    </div>
                    <h2 class="font-bold text-base">{{ $c->lesson?->title ?? $c->slug }}</h2>
                </div>
                <div class="flex items-center justify-between text-xs text-muted pt-2 border-t" style="border-color: var(--border-color);">
                    <span>Çətinlik: {{ $c->difficulty }}/5</span>
                    <span class="font-semibold">{{ $c->points }} XP</span>
                    <span>{{ $c->updated_at?->format('Y-m-d') ?? '—' }}</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection

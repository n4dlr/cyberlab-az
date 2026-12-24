@extends('layouts.app')
@section('title', 'Cheat Sheet Kitabxanası — CyberLab AZ')

@section('content')
<h1 class="text-2xl font-bold mb-2">Cheat Sheet Kitabxanası</h1>
<p class="text-sm text-muted mb-6">Hər dərsin əsas əmrləri, parametrləri və sürətli yoxlama siyahıları.</p>

<div class="space-y-5">
    @forelse($items as $item)
        <article class="surface rounded-xl p-5">
            <div class="flex items-center justify-between gap-2 mb-3 pb-2 border-b" style="border-color: var(--border-color);">
                <h2 class="font-bold text-lg">{{ $item['lesson']->code }} — {{ $item['lesson']->title }}</h2>
                <a href="{{ route('lessons.show', $item['lesson']->slug) }}" class="btn-secondary text-xs">Dərsə keç</a>
            </div>
            <div class="prose-cyber text-sm">
                {!! $item['html'] !!}
            </div>
        </article>
    @empty
        <div class="surface rounded-xl p-6 text-sm text-muted">
            Hələ cheat sheet əlavə edilməyib.
        </div>
    @endforelse
</div>
@endsection

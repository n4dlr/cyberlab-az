@extends('layouts.app')
@section('title', 'Axtarış (Search) — CyberLab AZ')

@section('content')
<h1 class="text-2xl font-bold mb-4">Axtarış nəticələri: "{{ $query }}"</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-lg mb-3">Dərslər ({{ $lessons->count() }})</h2>
        @forelse($lessons as $lesson)
            <div class="elevated rounded-lg p-3 mb-2">
                <a href="{{ route('lessons.show', $lesson->slug) }}" class="font-semibold text-sm hover:underline">
                    {{ $lesson->code }} — {{ $lesson->title }}
                </a>
            </div>
        @empty
            <p class="text-sm text-muted">Uyğun dərs tapılmadı.</p>
        @endforelse
    </section>

    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-lg mb-3">Lüğət terminləri ({{ $terms->count() }})</h2>
        @forelse($terms as $term)
            <div class="elevated rounded-lg p-3 mb-2">
                <p class="font-semibold text-sm">{{ $term->term }} ({{ $term->translation }})</p>
                <p class="text-xs text-muted mt-1">{{ $term->definition }}</p>
            </div>
        @empty
            <p class="text-sm text-muted">Uyğun termin tapılmadı.</p>
        @endforelse
    </section>
</div>
@endsection

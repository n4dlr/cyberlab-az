@extends('layouts.app')
@section('title', 'Lüğət (Glossary) — CyberLab AZ')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Kibertəhlükəsizlik Lüğəti (Glossary)</h1>
        <p class="text-sm text-muted">Azərbaycan dilində izah və mötərizədə ingilis texniki qarşılığı.</p>
    </div>
    <form action="{{ route('glossary') }}" method="GET" class="flex gap-2" role="search">
        <label for="glossary-q" class="sr-only">Termində axtar</label>
        <input id="glossary-q" name="q" value="{{ $filter }}" placeholder="Termin axtar..." class="elevated px-3 py-1.5 rounded text-sm">
        <button type="submit" class="btn-primary text-xs">Filtrlə</button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($terms as $term)
        <article class="surface rounded-xl p-4">
            <h2 class="font-bold text-base">{{ $term->translation }} <span class="text-muted font-normal">({{ $term->term }})</span></h2>
            <p class="text-sm text-muted mt-1">{{ $term->definition }}</p>
        </article>
    @empty
        <div class="surface rounded-xl p-6 text-sm text-muted col-span-2">
            Lüğət hələ boşdur.
        </div>
    @endforelse
</div>
@endsection

@extends('layouts.app')
@section('title', $lesson->code.' — '.$lesson->title)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div>
        <p class="text-xs text-muted">{{ $lesson->module->code }} • {{ $lesson->code }} • Çətinlik: {{ $lesson->difficulty }}/5 • {{ $lesson->est_minutes }} dəq</p>
        <h1 class="text-2xl font-bold">{{ $lesson->title }}</h1>
    </div>
    <a href="{{ route('roadmap') }}" class="btn-secondary text-xs">Yol xəritəsinə qayıt</a>
</div>

@if($sections->isEmpty())
    <div class="surface rounded-xl p-6 text-sm text-muted">Bu dərs üçün bölmələr tapılmadı.</div>
@else
    @php $current = $sections[$activeIndex]; @endphp
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
        <aside class="lg:col-span-1">
            {{-- Collapsible TOC drawer on mobile, open sidebar on desktop --}}
            <details class="surface p-4 lg:hidden mb-4">
                <summary class="font-bold text-sm cursor-pointer">☰ Bölmələr ({{ $sections->count() }})</summary>
                <ol class="space-y-2 text-sm mt-3">
                    @foreach($sections as $idx => $sec)
                        <li>
                            <a href="{{ route('lessons.show', ['id' => $lesson->slug, 'section' => $idx]) }}"
                               class="block px-3 py-2 {{ $idx === $activeIndex ? 'btn-primary text-xs' : 'elevated text-xs' }}">
                                {{ $idx + 1 }}. {{ ucfirst($sec['kind']) }}
                                @if($sec['bookmarked']) ★ @endif
                            </a>
                        </li>
                    @endforeach
                </ol>
                @if($lesson->labs->isNotEmpty())
                    <a href="{{ route('labs.show', $lesson->labs->first()->id) }}" class="btn-primary w-full text-xs mt-3">Praktiki Labı Aç (Terminal)</a>
                @endif
                @if($lesson->quiz)
                    <a href="{{ route('quizzes.show', $lesson->quiz->id) }}" class="btn-secondary w-full text-xs mt-2">Bölmə Testinə Keç (Quiz)</a>
                @endif
            </details>

            <div class="hidden lg:block surface p-4 sticky top-20">
                <h2 class="font-bold text-sm mb-3">Bölmələr ({{ $sections->count() }})</h2>
                <ol class="space-y-2 text-sm">
                    @foreach($sections as $idx => $sec)
                        <li>
                            <a href="{{ route('lessons.show', ['id' => $lesson->slug, 'section' => $idx]) }}"
                               class="block px-3 py-2 {{ $idx === $activeIndex ? 'btn-primary text-xs' : 'elevated text-xs' }}">
                                {{ $idx + 1 }}. {{ ucfirst($sec['kind']) }}
                                @if($sec['bookmarked']) ★ @endif
                            </a>
                        </li>
                    @endforeach
                </ol>

                @if($lesson->labs->isNotEmpty())
                    <div class="mt-4 pt-4 border-t" style="border-color: var(--border-color);">
                        <a href="{{ route('labs.show', $lesson->labs->first()->id) }}" class="btn-primary w-full text-xs">
                            Praktiki Labı Aç (Terminal)
                        </a>
                    </div>
                @endif

                @if($lesson->quiz)
                    <div class="mt-3 pt-3 border-t" style="border-color: var(--border-color);">
                        <a href="{{ route('quizzes.show', $lesson->quiz->id) }}" class="btn-secondary w-full text-xs">
                            Bölmə Testinə Keç (Quiz)
                        </a>
                    </div>
                @endif
            </div>
        </aside>

        <section class="lg:col-span-3 space-y-5">
            <article class="surface rounded-xl p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3 border-b" style="border-color: var(--border-color);">
                    <span class="text-xs font-semibold uppercase tracking-wide" style="color: var(--accent);">
                        Bölmə {{ $activeIndex + 1 }} / {{ $sections->count() }} — {{ $current['kind'] }}
                    </span>
                    <form action="{{ route('lessons.bookmark', $lesson->slug) }}" method="POST">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $current['id'] }}">
                        <button type="submit" class="btn-secondary text-xs">
                            {{ $current['bookmarked'] ? 'Əlfəcini sil ★' : 'Əlfəcinə əlavə et ☆' }}
                        </button>
                    </form>
                </div>

                <div class="prose-cyber text-sm sm:text-base">
                    {!! $current['body_html'] !!}
                </div>

                <div class="mt-6 pt-4 border-t flex flex-wrap items-center justify-between gap-2" style="border-color: var(--border-color);">
                    @if($activeIndex > 0)
                        <a href="{{ route('lessons.show', ['id' => $lesson->slug, 'section' => $activeIndex - 1]) }}" class="btn-secondary text-xs">← Əvvəlki bölmə</a>
                    @else
                        <span></span>
                    @endif

                    <div class="flex flex-wrap gap-2">
                        <form action="{{ route('lessons.progress', $lesson->slug) }}" method="POST">
                            @csrf
                            <input type="hidden" name="state" value="completed">
                            <input type="hidden" name="last_section_id" value="{{ $current['id'] }}">
                            <button type="submit" class="btn-primary text-xs">Dərsi tamamlandı kimi işarələ</button>
                        </form>
                        @if($activeIndex + 1 < $sections->count())
                            <a href="{{ route('lessons.show', ['id' => $lesson->slug, 'section' => $activeIndex + 1]) }}" class="btn-secondary text-xs">Növbəti bölmə →</a>
                        @endif
                    </div>
                </div>
            </article>

            <section class="surface rounded-xl p-5">
                <h2 class="font-bold text-base mb-2">Şəxsi qeydlərim (Personal Notes)</h2>
                <form action="{{ route('lessons.note.post', $lesson->slug) }}" method="POST" class="space-y-3">
                    @csrf
                    <label for="note-body" class="sr-only">Dərs qeydi</label>
                    <textarea id="note-body" name="body" rows="4" class="elevated w-full rounded-lg p-3 text-sm"
                              placeholder="Bu dərsdən əsas qeydlərinizi yazın...">{{ $note }}</textarea>
                    <button type="submit" class="btn-secondary text-xs">Qeydi yadda saxla</button>
                </form>
            </section>
        </section>
    </div>
@endif
@endsection

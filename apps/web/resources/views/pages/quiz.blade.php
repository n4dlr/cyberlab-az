@extends('layouts.app')
@section('title', 'Test (Quiz) — '.$quiz->lesson->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h1 class="text-2xl font-bold">{{ $quiz->lesson->code }} — Test (Quiz)</h1>
            <p class="text-sm text-muted">Keçid balı (Pass Score): {{ $quiz->pass_score }}% | Cəhdlər: {{ $attempts->count() }} / {{ $quiz->attempt_limit ?? '∞' }}</p>
        </div>
        <a href="{{ route('lessons.show', $quiz->lesson->slug) }}" class="btn-secondary text-xs">Dərsə qayıt</a>
    </div>

    @if($result)
        <div role="status" class="surface rounded-xl p-4 mb-5" style="border-color: {{ $result['passed'] ? 'var(--success)' : 'var(--warning)' }};">
            <p class="font-bold">Nəticə: {{ $result['score'] }}% ({{ $result['correct_count'] }}/{{ $result['total_questions'] }}) — {{ $result['passed'] ? 'Keçdiniz!' : 'Yenidən cəhd edin' }}</p>
            <ul class="mt-3 space-y-2 text-xs text-muted">
                @foreach($result['results'] as $item)
                    <li>Sual #{{ $loop->iteration }}: {{ $item['is_correct'] ? 'Doğru' : 'Yanlış' }} — {{ $item['explanation'] }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="quiz-stepper-form" action="{{ route('quizzes.attempts', $quiz->id) }}" method="POST" class="space-y-4">
        @csrf
        <div id="quiz-progress-bar-wrap" class="hidden surface p-3 flex items-center justify-between gap-3 text-xs">
            <span id="quiz-step-label" class="font-semibold">Sual 1 / {{ $quiz->questions->count() }}</span>
            <div class="flex-1 h-2 rounded bg-slate-700/40 overflow-hidden max-w-xs">
                <div id="quiz-progress-fill" class="h-full transition-all duration-200" style="width: 0%; background: var(--accent);"></div>
            </div>
        </div>
        @foreach($quiz->questions as $idx => $question)
            <fieldset data-quiz-step="{{ $idx }}" class="surface rounded-xl p-5">
                <legend class="font-semibold text-sm mb-3">{{ $idx + 1 }}. {{ $question->body }}</legend>
                <div class="space-y-2 text-sm">
                    @foreach($question->answers as $answer)
                        <label class="flex items-start gap-2.5 p-2 rounded hover:bg-slate-500/10 cursor-pointer">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required class="mt-1">
                            <span>{{ $answer->body }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <button id="quiz-prev-btn" type="button" class="btn-secondary hidden">← Əvvəlki</button>
            <div class="flex items-center gap-2 ml-auto">
                <button id="quiz-next-btn" type="button" class="btn-primary hidden">Növbəti →</button>
                <button id="quiz-submit-btn" type="submit" class="btn-primary">Testi təhvil ver</button>
            </div>
        </div>
    </form>
</div>
@endsection

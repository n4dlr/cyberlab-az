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

    <form action="{{ route('quizzes.attempts', $quiz->id) }}" method="POST" class="space-y-4">
        @csrf
        @foreach($quiz->questions as $idx => $question)
            <fieldset class="surface rounded-xl p-4">
                <legend class="font-semibold text-sm mb-3">{{ $idx + 1 }}. {{ $question->body }}</legend>
                <div class="space-y-2 text-sm">
                    @foreach($question->answers as $answer)
                        <label class="flex items-start gap-2">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required class="mt-1">
                            <span>{{ $answer->body }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <button type="submit" class="btn-primary">Testi təhvil ver</button>
    </form>
</div>
@endsection

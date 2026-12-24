@extends('layouts.app')
@section('title', 'Aralıqlı Təkrar (Spaced Repetition) — CyberLab AZ')

@section('content')
<h1 class="text-2xl font-bold mb-2">Aralıqlı Təkrar (Spaced Repetition)</h1>
<p class="text-sm text-muted mb-6">Yaddaşı möhkəmləndirmək üçün vaxtı çatmış sualları təkrarlayın.</p>

@if(session('review_feedback'))
    @php $fb = session('review_feedback'); @endphp
    <div role="status" class="surface rounded-xl p-4 mb-4 text-sm" style="border-color: {{ $fb['is_correct'] ? 'var(--success)' : 'var(--warning)' }};">
        <p class="font-bold">{{ $fb['is_correct'] ? 'Doğru cavab!' : 'Yanlış cavab — qısa müddətdə yenidən görünəcək.' }}</p>
        <p class="text-muted mt-1">{{ $fb['explanation'] }}</p>
    </div>
@endif

@forelse($cards as $card)
    <div class="surface rounded-xl p-5 mb-4">
        <p class="font-semibold text-sm mb-3">{{ $card->question->body }}</p>
        <form action="{{ route('review.answer', $card->id) }}" method="POST" class="space-y-2 text-sm">
            @csrf
            @foreach($card->question->answers as $ans)
                <label class="flex items-center gap-2">
                    <input type="radio" name="answer_ids[]" value="{{ $ans->id }}" required>
                    <span>{{ $ans->body }}</span>
                </label>
            @endforeach
            <button type="submit" class="btn-primary text-xs mt-2">Cavabla</button>
        </form>
    </div>
@empty
    <div class="surface rounded-xl p-6 text-sm text-muted">
        Hazırda təkrar gözləyən kart yoxdur. Dərs testlərini tamamladıqca burada təkrar kartları yaranacaq.
    </div>
@endforelse
@endsection

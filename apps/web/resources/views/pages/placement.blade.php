@extends('layouts.app')
@section('title', 'İlkin Səviyyə Testi (Placement Test) — CyberLab AZ')

@section('content')
<div class="max-w-2xl mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">İlkin səviyyə testi (Placement Test)</h1>
    <p class="text-sm text-muted mb-5">Hazırkı bilik səviyyənizi ölçün; yüksək nəticə başlanğıc dərsləri avtomatik aça bilər.</p>

    <form action="{{ route('placement.submit') }}" method="POST" class="space-y-5">
        @csrf
        @foreach($questions as $index => $q)
            <fieldset class="elevated rounded-lg p-4">
                <legend class="font-semibold text-sm mb-2">{{ $index + 1 }}. {{ $q['prompt'] }}</legend>
                <div class="space-y-2 text-sm">
                    @foreach($q['options'] as $key => $label)
                        <label class="flex items-center gap-2">
                            <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $key }}" required>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <button type="submit" class="btn-primary">Nəticəni hesabla</button>
    </form>
</div>
@endsection

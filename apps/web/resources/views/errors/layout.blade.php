@extends('layouts.app')
@section('title', $code.' — '.$title)

@section('content')
<div class="max-w-lg mx-auto surface rounded-xl p-6 text-center my-8">
    <p class="text-4xl font-bold mb-2" style="color: var(--accent);">{{ $code }}</p>
    <h1 class="text-xl font-bold mb-2">{{ $title }}</h1>
    <p class="text-sm text-muted mb-5">{{ $message }}</p>
    <a href="{{ route('home') }}" class="btn-primary text-sm">Ana səhifəyə qayıt</a>
</div>
@endsection

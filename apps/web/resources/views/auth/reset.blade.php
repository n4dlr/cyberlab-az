@extends('layouts.app')
@section('title', 'Parol Bərpası (Password Reset) — CyberLab AZ')

@section('content')
<div class="max-w-md mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Parol bərpası (Password Reset)</h1>
    <p class="text-sm text-muted mb-4">E-poçt ünvanınızı daxil edin.</p>

    <form action="{{ route('auth.password.reset') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium mb-1">E-poçt</label>
            <input id="email" name="email" type="email" required class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="btn-primary w-full">Bərpa sorğusu göndər</button>
    </form>
</div>
@endsection

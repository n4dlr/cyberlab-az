@extends('layouts.app')
@section('title', 'Giriş (Login) — CyberLab AZ')

@section('content')
<div class="max-w-md mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Hesaba giriş (Login)</h1>
    <p class="text-sm text-muted mb-5">Təlimə qaldığınız yerdən davam etmək üçün daxil olun.</p>

    <form action="{{ route('auth.login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium mb-1">E-poçt (Email)</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Parol (Password)</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="btn-primary w-full">Daxil ol</button>
    </form>

    <div class="mt-4 flex justify-between text-xs text-muted">
        <a href="{{ route('register') }}" class="underline">Yeni hesab yarat</a>
        <a href="{{ route('password.reset.view') }}" class="underline">Parolu unutmusunuz?</a>
    </div>
</div>
@endsection

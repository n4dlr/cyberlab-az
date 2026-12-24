@extends('layouts.app')
@section('title', 'Qeydiyyat (Register) — CyberLab AZ')

@section('content')
<div class="max-w-md mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Yeni hesab (Register)</h1>
    <p class="text-sm text-muted mb-5">0-dan peşəkar səviyyəyə addım-addım təlimə qoşulun.</p>

    <form action="{{ route('auth.register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Ad və soyad</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium mb-1">E-poçt (Email)</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Parol (minimum 10 simvol, böyük/kiçik hərf və rəqəm)</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Parolu təsdiqlə</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <label class="flex items-start gap-2 text-xs text-muted">
            <input type="checkbox" name="accept_ethics" value="1" class="mt-1">
            <span>Etik davranış qaydalarını (Ethical Guidelines) qəbul edirəm: yalnız icazəli lab daxilində təhlil aparacağam.</span>
        </label>
        <button type="submit" class="btn-primary w-full">Qeydiyyatdan keç</button>
    </form>
</div>
@endsection

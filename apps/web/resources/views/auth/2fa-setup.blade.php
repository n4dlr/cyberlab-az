@extends('layouts.app')
@section('title', '2FA Aktivləşdirmə (TOTP Setup) — CyberLab AZ')

@section('content')
<div class="max-w-lg mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">İki faktorlu autentifikasiya (2FA TOTP)</h1>
    <p class="text-sm text-muted mb-4">Aşağıdakı gizli açarı authenticator tətbiqinizə (məs. Aegis, FreeOTP) əlavə edin və 6 rəqəmli kodu daxil edin.</p>

    <div class="elevated rounded-lg p-3 mb-4 text-xs break-all">
        <p class="font-semibold mb-1">TOTP Gizli Açar (Secret):</p>
        <code>{{ $secret }}</code>
        <p class="font-semibold mt-2 mb-1">OTPAuth URI:</p>
        <code>{{ $otpauthUri }}</code>
    </div>

    <form action="{{ route('auth.2fa.enable') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="code" class="block text-sm font-medium mb-1">6 rəqəmli TOTP kodu</label>
            <input id="code" name="code" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="btn-primary w-full">2FA-nı aktivləşdir</button>
    </form>
</div>
@endsection

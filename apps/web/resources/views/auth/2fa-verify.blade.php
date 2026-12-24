@extends('layouts.app')
@section('title', '2FA Təsdiqləmə — CyberLab AZ')

@section('content')
<div class="max-w-md mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">2FA Təsdiqi (Two-Factor Verification)</h1>
    <p class="text-sm text-muted mb-4">Authenticator tətbiqindən 6 rəqəmli kodu daxil edin.</p>

    <form action="{{ route('auth.2fa.verify') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="code" class="block text-sm font-medium mb-1">TOTP Kodu</label>
            <input id="code" name="code" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required
                   class="elevated w-full rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="btn-primary w-full">Təsdiqlə</button>
    </form>
</div>
@endsection

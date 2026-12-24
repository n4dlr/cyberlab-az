@extends('layouts.app')
@section('title', 'Sertifikat — CyberLab AZ')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4 print:hidden">
        <h1 class="text-2xl font-bold">Tamamlama Sertifikatı (Certificate)</h1>
        <button type="button" onclick="window.print()" class="btn-primary text-sm">PDF kimi çap et / Yüklə</button>
    </div>

    <div class="surface rounded-2xl p-8 sm:p-12 text-center space-y-6 border-2" style="border-color: var(--accent);">
        <div class="space-y-1">
            <p class="text-xs tracking-widest uppercase text-muted">CyberLab AZ • Kibertəhlükəsizlik Təlim Platforması</p>
            <h2 class="text-3xl sm:text-4xl font-bold">Uğur Sertifikatı</h2>
        </div>

        <p class="text-sm text-muted">Bu sertifikat təsdiqləyir ki,</p>
        <p class="text-2xl sm:text-3xl font-bold" style="color: var(--accent);">{{ $user->name }}</p>
        <p class="text-sm text-muted max-w-lg mx-auto">
            CyberLab AZ platformasında praktiki, izolyasiyalı laboratoriyalar və etik kibertəhlükəsizlik tapşırıqları üzrə aşağıdakı nəticələri əldə etmişdir.
        </p>

        <div class="grid grid-cols-3 gap-3 max-w-md mx-auto">
            <div class="elevated rounded-lg p-3">
                <div class="text-xs text-muted">Dərslər</div>
                <div class="text-lg font-bold">{{ $completedLessons }} / {{ $totalLessons }}</div>
            </div>
            <div class="elevated rounded-lg p-3">
                <div class="text-xs text-muted">CTF Həlləri</div>
                <div class="text-lg font-bold">{{ $solvedCtfs }}</div>
            </div>
            <div class="elevated rounded-lg p-3">
                <div class="text-xs text-muted">Ümumi XP</div>
                <div class="text-lg font-bold">{{ $totalXp }}</div>
            </div>
        </div>

        <div class="pt-4 border-t flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-muted" style="border-color: var(--border-color);">
            <span>Tarix: {{ now()->format('Y-m-d') }}</span>
            <span class="font-mono">Təsdiq kodu (HMAC): <strong>{{ $verifyCode }}</strong></span>
        </div>
    </div>
</div>
@endsection

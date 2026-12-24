@extends('layouts.app')
@section('title', 'Müəllim Paneli — CyberLab AZ')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">Müəllim Paneli (Instructor Dashboard)</h1>
    <p class="text-sm text-muted mt-1">Tələbə statistikaları, CTF həll göstəriciləri və gözləyən writeup təsdiqləri.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">Tələbələr</div>
        <div class="text-2xl font-bold mt-1">{{ $studentsCount }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">CTF Tapşırıqları</div>
        <div class="text-2xl font-bold mt-1">{{ $challengesCount }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">Ümumi Düzgün Həllər</div>
        <div class="text-2xl font-bold mt-1">{{ $totalSolves }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">Aktiv Lablar</div>
        <div class="text-2xl font-bold mt-1">{{ $activeLabs }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <section class="surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Təsdiq Gözləyən Writeup-lar</h2>
        @forelse($pendingWriteups as $w)
            <div class="elevated rounded-lg p-3 mb-3 text-sm space-y-2">
                <div class="flex items-center justify-between text-xs text-muted">
                    <span class="font-semibold">{{ $w->challenge?->lesson?->code ?? $w->challenge?->slug }}</span>
                    <span>{{ $w->author?->name }}</span>
                </div>
                <p class="whitespace-pre-wrap text-xs">{{ \Illuminate\Support\Str::limit($w->body, 300) }}</p>
                <div class="flex gap-2">
                    <form action="{{ route('instructor.writeups.review', $w->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="btn-primary text-xs">Təsdiqlə</button>
                    </form>
                    <form action="{{ route('instructor.writeups.review', $w->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="btn-secondary text-xs">Rədd et</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-muted">Gözləyən writeup yoxdur.</p>
        @endforelse
    </section>

    <section class="surface rounded-xl p-5 overflow-x-auto">
        <h2 class="font-bold text-base mb-3">CTF Həll Statistikası</h2>
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b text-muted" style="border-color: var(--border-color);">
                    <th class="py-2">Kod</th>
                    <th class="py-2">Kateqoriya</th>
                    <th class="py-2 text-right">Cəhdlər</th>
                    <th class="py-2 text-right">Həllər</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topChallenges as $c)
                    <tr class="border-b last:border-0" style="border-color: var(--border-color);">
                        <td class="py-2 font-mono">{{ $c->lesson?->code ?? $c->slug }}</td>
                        <td class="py-2">{{ $c->category }}</td>
                        <td class="py-2 text-right">{{ $c->total_attempts }}</td>
                        <td class="py-2 text-right font-bold">{{ $c->correct_solves }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>
@endsection

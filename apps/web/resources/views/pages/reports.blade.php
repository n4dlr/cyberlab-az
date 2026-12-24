@extends('layouts.app')
@section('title', 'Pentest Hesabat Redaktoru — CyberLab AZ')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">Hesabat Redaktoru (Pentest Reports)</h1>
    <p class="text-sm text-muted mt-1">Executive Summary, tapıntı, sübut, CVSS, remediation və retest bölmələri ilə strukturlaşdırılmış hesabat göndərin.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    <section class="lg:col-span-6 surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Yeni Hesabat Yaz</h2>
        <form action="{{ route('reports.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="challenge_id" class="block text-xs font-semibold mb-1">Tapşırıq / Challenge</label>
                <select id="challenge_id" name="challenge_id" required class="elevated w-full rounded-lg px-3 py-2 text-sm">
                    @foreach($challenges as $c)
                        <option value="{{ $c->id }}">{{ $c->lesson?->code ?? $c->slug }} — {{ $c->lesson?->title ?? $c->slug }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="body_md" class="block text-xs font-semibold mb-1">Hesabat Mətni (Markdown, min 50 simvol)</label>
                <textarea id="body_md" name="body_md" rows="12" required class="elevated w-full rounded-lg p-3 text-sm font-mono"
                          placeholder="## Executive Summary&#10;...&#10;&#10;## Tapıntı və Sübut&#10;...&#10;&#10;## Remediation və Retest&#10;...">{{ old('body_md') }}</textarea>
            </div>
            <button type="submit" class="btn-primary text-sm">Hesabatı Göndər</button>
        </form>
    </section>

    <section class="lg:col-span-6 surface rounded-xl p-5 flex flex-col">
        <h2 class="font-bold text-base mb-3">Canlı Markdown Önizləmə (Preview)</h2>
        <div id="report-preview" class="elevated rounded-lg p-4 text-sm flex-1 min-h-[260px] overflow-auto"></div>
    </section>
</div>

<section class="space-y-4">
    <h2 class="font-bold text-base">Göndərdiyim Hesabatlar ({{ $reports->count() }})</h2>
    @forelse($reports as $r)
        <article class="surface rounded-xl p-4 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                <span class="elevated px-2 py-0.5 rounded font-mono">{{ $r->challenge?->lesson?->code ?? $r->challenge?->slug }}</span>
                <span>
                    @if($r->score !== null)
                        <strong style="color: var(--success);">Qiymət: {{ $r->score }}/100</strong>
                    @else
                        Yoxlama gözləyir
                    @endif
                </span>
            </div>
            <div class="prose-cyber text-sm">{!! $r->rendered_html !!}</div>
        </article>
    @empty
        <div class="surface rounded-xl p-6 text-sm text-muted text-center">
            Hələ göndərilmiş hesabatınız yoxdur.
        </div>
    @endforelse
</section>
@endsection

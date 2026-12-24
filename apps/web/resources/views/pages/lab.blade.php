@extends('layouts.app')
@section('title', 'Lab: '.$lab->lesson->code.' — '.$lab->lesson->title)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div>
        <p class="text-xs text-muted">{{ $lab->lesson->code }} • Runtime: {{ $lab->runtime }} • Şəbəkə: {{ $lab->network_profile }} • CPU: {{ $lab->cpu_limit }} / RAM: {{ $lab->mem_limit }} MiB</p>
        <h1 class="text-2xl font-bold">{{ $lab->lesson->title }} — Praktiki Lab</h1>
    </div>
    <a href="{{ route('lessons.show', $lab->lesson->slug) }}" class="btn-secondary text-xs">Dərsə qayıt</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <section class="lg:col-span-5 space-y-4">
        <div class="surface rounded-xl p-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-bold text-base">Lab İdarəetməsi</h2>
                @if($instance)
                    <span class="elevated px-2 py-0.5 rounded text-xs font-mono">
                        TTL: <span id="lab-ttl-countdown" data-expires-at="{{ $instance->expires_at?->toIso8601String() }}">--:--</span>
                    </span>
                @else
                    <span class="elevated px-2 py-0.5 rounded text-xs">Dayandırılıb</span>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                @if(! $instance)
                    <form action="{{ route('labs.start', $lab->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary text-xs">Labı Başlat (Start)</button>
                    </form>
                @else
                    <form action="{{ route('lab_instances.verify', $instance->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary text-xs">Yoxla (Verify)</button>
                    </form>
                    <form action="{{ route('lab_instances.reset', $instance->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary text-xs">Sıfırla (Reset)</button>
                    </form>
                    @if(! $extendedOnce)
                        <form action="{{ route('lab_instances.extend', $instance->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-secondary text-xs">Vaxtı Uzat (+30 dəq)</button>
                        </form>
                    @endif
                    <form action="{{ route('lab_instances.stop', $instance->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary text-xs">Dayandır (Stop)</button>
                    </form>
                @endif
            </div>

            @if(session('verify_result'))
                @php $vr = session('verify_result'); @endphp
                <div role="status" class="elevated rounded-lg p-3 text-xs" style="border-color: {{ !empty($vr['passed']) ? 'var(--success)' : 'var(--warning)' }};">
                    <p class="font-bold mb-1">{{ !empty($vr['passed']) ? 'Uğurlu yoxlama!' : 'Hələ tamamlanmayıb' }}</p>
                    <pre class="whitespace-pre-wrap">{{ $vr['stdout'] ?? '' }} {{ $vr['stderr'] ?? '' }}</pre>
                    @if(!empty($vr['flag']))
                        <div class="mt-2 pt-2 border-t" style="border-color: var(--border-color);">
                            <p class="font-semibold mb-1">Dinamik Flagınız:</p>
                            <code class="block p-2 rounded bg-slate-950 text-emerald-400 select-all break-all">{{ $vr['flag'] }}</code>
                            @if(!empty($vr['challenge_slug']))
                                <a href="{{ route('challenges.show', $vr['challenge_slug']) }}" class="btn-primary text-xs mt-2 inline-flex">CTF səhifəsinə keçib Flagı Göndər</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <article class="surface rounded-xl p-4">
            <h2 class="font-bold text-base mb-2">Təlimat (Instructions)</h2>
            <div class="prose-cyber text-sm">
                {!! $instructionsHtml !!}
            </div>
        </article>

        @if($hints->isNotEmpty())
            <section class="surface rounded-xl p-4">
                <h2 class="font-bold text-base mb-2">İpucular (Hints)</h2>
                <div class="space-y-2 text-xs">
                    @foreach($hints as $hint)
                        <details class="elevated rounded p-2.5">
                            <summary class="cursor-pointer font-semibold">İpucu #{{ $hint->position }}</summary>
                            <p class="mt-2 text-muted">{{ $hint->body }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif
    </section>

    <section class="lg:col-span-7">
        <div class="surface rounded-xl p-4 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h2 class="font-bold text-base">
                        {{ $lab->runtime === 'novnc' ? 'Qrafik Lab (noVNC)' : 'İnteraktiv Terminal (xterm.js)' }}
                    </h2>
                    <p id="terminal-status" class="text-xs text-muted">
                        {{ $instance ? 'Hazırlanır...' : 'Terminalə qoşulmaq üçün labı başladın.' }}
                    </p>
                </div>
                @if($instance)
                    <button id="terminal-reconnect" type="button" class="btn-secondary text-xs">Yenidən qoşul</button>
                @endif
            </div>

            @if($instance)
                @if($lab->runtime === 'novnc')
                    <div class="elevated rounded-lg p-6 text-center text-sm flex-1 flex flex-col items-center justify-center gap-3">
                        <p class="font-semibold">noVNC Qrafik Masaüstü Sessiyası (İnstansiya #{{ $instance->id }})</p>
                        <p class="text-xs text-muted">Obraz: <code>cyberlab/novnc-desktop:latest</code> • Proxy: <code>/ws/lab-instances/{{ $instance->id }}/novnc</code></p>
                        <div class="flex flex-wrap gap-2 justify-center">
                            <button id="novnc-connect-btn" type="button" class="btn-primary text-xs"
                                    data-ticket-url="{{ route('lab_instances.terminal', $instance->id) }}">
                                noVNC Proxy Yoxla / Qoşul
                            </button>
                        </div>
                        <p id="novnc-status" class="text-xs text-muted">Qoşulmaq üçün düyməni sıxın.</p>
                    </div>
                @else
                    <div id="xterm-container"
                         data-ticket-url="{{ route('lab_instances.terminal', $instance->id) }}"
                         aria-label="İnteraktiv lab terminalı"
                         class="rounded-lg overflow-hidden bg-slate-950 p-2 min-h-[380px] flex-1"></div>
                @endif
            @else
                <div class="elevated rounded-lg p-8 text-center text-sm text-muted min-h-[380px] flex items-center justify-center">
                    Soldakı "Labı Başlat (Start)" düyməsini sıxaraq izolyasiyalı konteynerinizi işə salın.
                </div>
            @endif
        </div>
    </section>
</div>

@vite(['resources/js/lab-terminal.js'])
@endsection

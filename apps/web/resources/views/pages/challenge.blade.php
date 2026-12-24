@extends('layouts.app')
@section('title', 'CTF: '.($challenge->lesson?->code ?? $challenge->slug).' — CyberLab AZ')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <div class="flex flex-wrap items-center gap-2 text-xs text-muted mb-1">
            <span class="elevated px-2 py-0.5 rounded font-mono">{{ $challenge->lesson?->code }}</span>
            <span class="elevated px-2 py-0.5 rounded">{{ $challenge->category }}</span>
            <span>Çətinlik: {{ $challenge->difficulty }}/5</span>
            <span class="font-semibold">{{ $challenge->points }} XP</span>
            @if($solved)
                <span class="px-2 py-0.5 rounded font-semibold" style="background: var(--success); color: #fff;">Həll edilib</span>
            @endif
        </div>
        <h1 class="text-2xl font-bold">{{ $challenge->lesson?->title ?? $challenge->slug }} — CTF</h1>
    </div>
    <div class="flex flex-wrap gap-2">
        @if($challenge->lesson)
            <a href="{{ route('lessons.show', $challenge->lesson->slug) }}" class="btn-secondary text-xs">Dərsi Aç</a>
        @endif
        @if($lab)
            @if($labUnlocked)
                <a href="{{ route('labs.show', $lab->id) }}" class="btn-primary text-xs">Labı Aç</a>
            @else
                <a href="{{ route('roadmap') }}" class="btn-secondary text-xs" title="Əvvəlki dərsləri tamamlayaraq labı açın">🔒 Lab kilidlidir (Yol Xəritəsi)</a>
            @endif
        @endif
        <a href="{{ route('challenges.index') }}" class="btn-secondary text-xs">Kataloqa qayıt</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <section class="lg:col-span-7 space-y-5">
        <article class="surface rounded-xl p-5">
            <h2 class="font-bold text-base mb-3">Tapşırıq və Təlimat (Challenge Prompt)</h2>
            @if($promptHtml)
                <div class="prose-cyber text-sm">{!! $promptHtml !!}</div>
            @else
                <p class="text-sm text-muted">
                    <strong>Labı Aç</strong> düyməsi ilə izolyasiyalı konteyneri işə salın, tapşırığı yerinə yetirib <strong>Yoxla (Verify)</strong> düyməsini sıxın və əldə etdiyiniz <code>CYBERLAB{...}</code> flagını aşağıda göndərin.
                </p>
            @endif
        </article>

        <div class="surface rounded-xl p-5">
            <h2 class="font-bold text-base mb-3">Flag Göndər (Dynamic HMAC)</h2>
            <p class="text-xs text-muted mb-3">
                Flag formatı: <code>CYBERLAB{...}</code>. Labda <strong>Yoxla (Verify)</strong> uğurla keçdikdə sizə xas dinamik flag göstərilir. Düzgün flag təhlükəsiz şəkildə HMAC ilə yoxlanılır və açıq formada saxlanılmır.
            </p>
            <form action="{{ route('challenges.submit', $challenge->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                @csrf
                <label for="flag-input" class="sr-only">Flag</label>
                <input id="flag-input" name="flag" type="text" required placeholder="CYBERLAB{...}"
                       class="elevated px-3 py-2 rounded-lg text-sm font-mono flex-1">
                <button type="submit" class="btn-primary text-sm">Göndər</button>
            </form>
        </div>

        <div class="surface rounded-xl p-5">
            <h2 class="font-bold text-base mb-3">İpucular (Hints)</h2>
            @if($challenge->hints->isEmpty())
                <p class="text-sm text-muted">Bu tapşırıq üçün əlavə ipucu yoxdur.</p>
            @else
                <div class="space-y-3">
                    @foreach($challenge->hints as $hint)
                        @php $unlocked = in_array($hint->id, $unlockedHintIds, true); @endphp
                        <div class="elevated rounded-lg p-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm">İpucu #{{ $hint->position }}</span>
                                @if($unlocked)
                                    <span class="text-xs text-muted">Açılıb (-{{ $hint->cost }} XP)</span>
                                @else
                                    <form action="{{ route('hints.unlock', $hint->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-secondary text-xs">Aç (-{{ $hint->cost }} XP)</button>
                                    </form>
                                @endif
                            </div>
                            @if($unlocked)
                                <p class="text-sm mt-2">{{ $hint->body }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if($solved && $solutionHtml)
            <article class="surface rounded-xl p-5">
                <h2 class="font-bold text-base mb-3">Rəsmi Həll İzahı (Solution)</h2>
                <div class="prose-cyber text-sm">{!! $solutionHtml !!}</div>
            </article>
        @endif

        <div class="surface rounded-xl p-5 space-y-4">
            <h2 class="font-bold text-base">Writeup-lar</h2>
            @if($solved)
                <form action="{{ route('challenges.writeups', $challenge->id) }}" method="POST" class="space-y-2">
                    @csrf
                    <label for="writeup-body" class="text-xs text-muted block">Öz həll yolunuzu paylaşın (ən azı 30 simvol):</label>
                    <textarea id="writeup-body" name="body" rows="4" required class="elevated w-full rounded-lg p-3 text-sm"
                              placeholder="Addımları, istifadə etdiyiniz əmrləri və müdafiə tövsiyələrini yazın..."></textarea>
                    <button type="submit" class="btn-secondary text-xs">Writeup göndər</button>
                </form>
            @else
                <p class="text-xs text-muted">Writeup göndərmək və rəsmi həlli görmək üçün əvvəlcə challenge-i həll edin.</p>
            @endif

            @foreach($writeups as $w)
                <div class="elevated rounded-lg p-3 text-sm">
                    <div class="flex items-center justify-between text-xs text-muted mb-1">
                        <span>{{ $w->author?->name ?? 'Tələbə' }}</span>
                        <span>{{ $w->status }}</span>
                    </div>
                    <p class="whitespace-pre-wrap">{{ $w->body }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <aside class="lg:col-span-5 space-y-5">
        <div class="surface rounded-xl p-5">
            <h2 class="font-bold text-base mb-3">Son Cəhdləriniz</h2>
            @if($submissions->isEmpty())
                <p class="text-sm text-muted">Hələ flag göndərməmisiniz.</p>
            @else
                <ul class="space-y-2 text-xs">
                    @foreach($submissions as $sub)
                        <li class="elevated rounded px-3 py-2 flex items-center justify-between">
                            <span class="font-semibold" style="color: {{ $sub->is_correct ? 'var(--success)' : 'var(--danger)' }};">
                                {{ $sub->is_correct ? 'Düzgün' : 'Səhv' }}
                            </span>
                            <span class="text-muted font-mono">{{ substr($sub->submitted_hash, 0, 10) }}…</span>
                            <span class="text-muted">{{ $sub->created_at?->format('H:i:s') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </aside>
</div>
@endsection

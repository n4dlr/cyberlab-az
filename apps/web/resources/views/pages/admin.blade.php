@extends('layouts.app')
@section('title', 'Admin Paneli — CyberLab AZ')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Admin Paneli</h1>
        <p class="text-sm text-muted">İstifadəçi, rol, yarış, məzmun importu və Orchestrator nəzarəti.</p>
    </div>
    <form action="{{ route('admin.content.import') }}" method="POST">
        @csrf
        <button type="submit" class="btn-primary text-sm">Məzmunu Import Et</button>
    </form>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">Dərslər</div>
        <div class="text-2xl font-bold mt-1">{{ $lessonCount }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">CTF Tapşırıqları</div>
        <div class="text-2xl font-bold mt-1">{{ $challengeCount }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">İstifadəçilər</div>
        <div class="text-2xl font-bold mt-1">{{ $userCount }}</div>
    </div>
    <div class="surface rounded-xl p-4">
        <div class="text-xs text-muted">Aktiv Lablar</div>
        <div class="text-2xl font-bold mt-1">{{ $activeLabCount }}</div>
    </div>
</div>

@if($capabilities)
    <section class="surface rounded-xl p-4 mb-6 text-xs flex flex-wrap gap-3 items-center">
        <span class="font-bold text-sm">Orchestrator:</span>
        <span class="elevated px-2 py-1 rounded">KVM: {{ !empty($capabilities['vm']['kvm_available']) ? 'Aktiv' : 'Yoxdur (Docker simulyator)' }}</span>
        <span class="elevated px-2 py-1 rounded">QEMU: {{ $capabilities['vm']['qemu_binary'] ?? 'Yoxdur' }}</span>
        <span class="elevated px-2 py-1 rounded">Obrazlar: {{ count($capabilities['allowed_images'] ?? []) }}</span>
        <span class="elevated px-2 py-1 rounded">noVNC: {{ $capabilities['novnc_image'] ?? '-' }}</span>
    </section>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    <section class="lg:col-span-7 surface rounded-xl p-5 overflow-x-auto">
        <h2 class="font-bold text-base mb-3">İstifadəçilər və Rollar</h2>
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b" style="border-color: var(--border-color);">
                    <th class="py-2 pr-2">Email</th>
                    <th class="py-2 pr-2">Rol</th>
                    <th class="py-2 pr-2">Status</th>
                    <th class="py-2">Əməliyyat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr class="border-b last:border-0" style="border-color: var(--border-color);">
                        <td class="py-2 pr-2">{{ $u->email }}</td>
                        <td class="py-2 pr-2">
                            <form action="{{ route('admin.users.role', $u->id) }}" method="POST" class="flex gap-1">
                                @csrf
                                <select name="role" class="elevated rounded px-1.5 py-0.5 text-xs">
                                    @foreach(['student','instructor','admin'] as $r)
                                        <option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-secondary text-[11px] px-2 py-0.5">Saxla</button>
                            </form>
                        </td>
                        <td class="py-2 pr-2">{{ $u->disabled_at ? 'Deaktiv' : 'Aktiv' }}</td>
                        <td class="py-2">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-secondary text-[11px] px-2 py-0.5">{{ $u->disabled_at ? 'Aktiv et' : 'Blokla' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="lg:col-span-5 surface rounded-xl p-5">
        <h2 class="font-bold text-base mb-3">Yeni CTF Yarışı Yarat</h2>
        <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input name="title" type="text" required placeholder="Yarışın adı (məs: Bahar CTF 2027)" class="elevated w-full rounded px-3 py-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <input name="starts_at" type="datetime-local" required class="elevated w-full rounded px-2 py-2">
                <input name="ends_at" type="datetime-local" required class="elevated w-full rounded px-2 py-2">
            </div>
            <select name="scoring_mode" class="elevated w-full rounded px-3 py-2">
                <option value="dynamic">Dynamic Scoring</option>
                <option value="static">Static Scoring</option>
            </select>
            <button type="submit" class="btn-primary w-full text-xs">Yarış Yarat</button>
        </form>

        @if($events->isNotEmpty())
            <div class="mt-4 pt-3 border-t space-y-2 text-xs" style="border-color: var(--border-color);">
                @foreach($events as $ev)
                    <div class="elevated rounded px-2.5 py-1.5 flex justify-between">
                        <span class="font-semibold">{{ $ev->title }}</span>
                        <span class="text-muted">{{ $ev->scoring_mode }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>

<section class="surface rounded-xl p-5">
    <h2 class="font-bold text-lg mb-3">Son Audit Jurnalı (Audit Logs)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b" style="border-color: var(--border-color);">
                    <th class="py-2 pr-3">Tarix</th>
                    <th class="py-2 pr-3">İcraçı</th>
                    <th class="py-2 pr-3">Əməliyyat</th>
                    <th class="py-2 pr-3">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="border-b" style="border-color: var(--border-color);">
                        <td class="py-2 pr-3">{{ $log->created_at }}</td>
                        <td class="py-2 pr-3">{{ $log->actor?->email ?? 'Sistem' }}</td>
                        <td class="py-2 pr-3 font-mono">{{ $log->action }}</td>
                        <td class="py-2 pr-3">{{ $log->ip }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-muted">Audit qeydi yoxdur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

<!DOCTYPE html>
<html lang="az" data-theme="{{ auth()->user()?->theme ?? 'dark' }}" @if(auth()->check()) data-user-theme-locked="1" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CyberLab AZ — Azərbaycan dilində 0-dan peşəkar səviyyəyə kibertəhlükəsizlik təlimi, izolyasiyalı Docker laboratoriyaları və dinamik HMAC CTF platforması.">
    <title>@yield('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">Əsas məzmuna keç</a>

    {{-- Desktop & Mobile Top Header (max 6 primary nav items on desktop) --}}
    <header class="site-header sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-tight flex items-center gap-2 shrink-0">
                <span class="w-8 h-8 flex items-center justify-center shrink-0 rounded"
                      style="background: var(--accent); color: var(--accent-contrast);" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8.5-7 9-4-.5-7-4.5-7-9V7l7-4z"/>
                    </svg>
                </span>
                <span>CyberLab <span style="color: var(--accent);">AZ</span></span>
            </a>
            @auth
                <button id="sidebar-toggle" type="button"
                        class="hidden lg:inline-flex btn-secondary text-xs px-2.5 min-h-[36px]"
                        aria-label="Yan paneli aç və ya yığ"
                        aria-expanded="false"
                        aria-controls="desktop-sidebar">
                    ☰ Panel
                </button>
            @endauth

            <nav aria-label="Əsas naviqasiya" class="hidden md:flex items-center gap-1 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Panel</a>
                    <a href="{{ route('roadmap') }}" class="nav-link {{ request()->routeIs('roadmap', 'lessons.*') ? 'nav-link-active' : '' }}" @if(request()->routeIs('roadmap', 'lessons.*')) aria-current="page" @endif>Dərslər</a>
                    <a href="{{ route('challenges.index') }}" class="nav-link {{ request()->routeIs('challenges.*') ? 'nav-link-active' : '' }}" @if(request()->routeIs('challenges.*')) aria-current="page" @endif>CTF</a>
                    <a href="{{ route('leaderboard') }}" class="nav-link {{ request()->routeIs('leaderboard') ? 'nav-link-active' : '' }}" @if(request()->routeIs('leaderboard')) aria-current="page" @endif>Reytinq</a>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'nav-link-active' : '' }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>Hesabat</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>Admin</a>
                    @else
                        <a href="{{ route('teams.index') }}" class="nav-link {{ request()->routeIs('teams.*') ? 'nav-link-active' : '' }}" @if(request()->routeIs('teams.*')) aria-current="page" @endif>Komanda</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'nav-link-active' : '' }}" @if(request()->routeIs('login')) aria-current="page" @endif>Giriş</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm">Qeydiyyat</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <button id="theme-toggle" type="button" class="btn-secondary text-xs px-3"
                        aria-label="Tema — açıq və qaranlıq temanı dəyiş"
                        aria-pressed="{{ (auth()->user()?->theme ?? 'dark') === 'dark' ? 'true' : 'false' }}">
                    Tema
                </button>

                @auth
                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('profile') }}" class="btn-secondary text-xs px-3">Profil</a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-secondary text-xs px-3">Çıxış</button>
                        </form>
                    </div>
                @endauth

                <button id="mobile-menu-toggle" type="button" class="md:hidden btn-secondary text-xs px-3"
                        aria-expanded="false" aria-controls="mobile-nav" aria-label="Menyu — mobil menyunu aç">
                    Menyu
                </button>
            </div>
        </div>

        <nav id="mobile-nav" aria-label="Mobil əlavə menyu" class="hidden md:hidden border-t px-4 py-3 space-y-1 text-sm" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            @auth
                <form action="{{ route('search') }}" method="GET" class="flex gap-2 mb-3" role="search">
                    <label for="mob-search" class="sr-only">Axtarış</label>
                    <input id="mob-search" name="q" type="search" placeholder="Dərs və ya termin axtar..." class="elevated px-3 w-full text-sm">
                    <button type="submit" class="btn-primary text-xs">Tap</button>
                </form>
                <a href="{{ route('reports.index') }}" class="block py-2 px-2">Hesabat Redaktoru</a>
                <a href="{{ route('teams.index') }}" class="block py-2 px-2">Komandalar və Yarışlar</a>
                <a href="{{ route('review') }}" class="block py-2 px-2">Təkrar (Spaced Repetition)</a>
                <a href="{{ route('glossary') }}" class="block py-2 px-2">Lüğət (Glossary)</a>
                <a href="{{ route('cheatsheets') }}" class="block py-2 px-2">Cheat Sheet Kitabxanası</a>
                <a href="{{ route('certificate.show') }}" class="block py-2 px-2">Sertifikat (PDF)</a>
                @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <a href="{{ route('instructor.index') }}" class="block py-2 px-2">Müəllim Paneli</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="block py-2 px-2 font-bold" style="color: var(--accent);">Admin Paneli</a>
                @endif
                <form action="{{ route('auth.logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit" class="btn-secondary w-full text-sm">Çıxış</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 px-2">Giriş</a>
                <a href="{{ route('register') }}" class="block py-2 px-2 font-bold" style="color: var(--accent);">Qeydiyyat</a>
            @endauth
        </nav>
    </header>

    <div class="flex-1 flex max-w-7xl w-full mx-auto">
        @auth
            <aside id="desktop-sidebar" aria-label="Sürətli bölmələr"
                   class="hidden lg:flex flex-col w-52 shrink-0 border-r px-3 py-6 gap-1 text-xs"
                   style="border-color: var(--border-color); background-color: var(--bg-surface);">
                <p class="eyebrow px-2 mb-2">Bölmələr</p>
                <a href="{{ route('dashboard') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('dashboard') ? 'font-bold text-sky-400' : 'text-muted' }}">Şəxsi Panel</a>
                <a href="{{ route('roadmap') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('roadmap', 'lessons.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Yol Xəritəsi (91)</a>
                <a href="{{ route('challenges.index') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('challenges.*') ? 'font-bold text-sky-400' : 'text-muted' }}">CTF Kataloqu</a>
                <a href="{{ route('review') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('review') ? 'font-bold text-sky-400' : 'text-muted' }}">Təkrar Kartları</a>
                <a href="{{ route('glossary') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('glossary') ? 'font-bold text-sky-400' : 'text-muted' }}">Lüğət</a>
                <a href="{{ route('cheatsheets') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('cheatsheets') ? 'font-bold text-sky-400' : 'text-muted' }}">Cheat Sheets</a>
                <a href="{{ route('reports.index') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('reports.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Hesabat Redaktoru</a>
                <a href="{{ route('teams.index') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('teams.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Komandalar</a>
                <a href="{{ route('certificate.show') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('certificate.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Sertifikat (PDF)</a>
                @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <a href="{{ route('instructor.index') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('instructor.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Müəllim Paneli</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="px-2 py-2 rounded hover:bg-slate-500/10 {{ request()->routeIs('admin.*') ? 'font-bold text-sky-400' : 'text-muted' }}">Admin Paneli</a>
                @endif
                <p class="mt-auto px-2 pt-4 text-[11px] text-muted">Sürətli axtarış: <kbd class="elevated px-1.5 py-0.5">Ctrl+K</kbd></p>
            </aside>
        @endauth

        <main id="main-content" class="flex-1 min-w-0 px-4 sm:px-6 py-6 sm:py-8 pb-24 md:pb-8">
        @if(session('status'))
            <div role="status" class="surface px-4 py-3 mb-6 text-sm font-medium flex items-start gap-2" style="border-color: var(--success);">
                <span class="shrink-0 font-bold" style="color: var(--success);" aria-hidden="true">✓</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="surface px-4 py-3 mb-6 text-sm" style="border-color: var(--danger);">
                <p class="font-semibold mb-1 flex items-center gap-2" style="color: var(--danger);">
                    <span aria-hidden="true">⚠</span> Xəta baş verdi:
                </p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
        </main>
    </div>

    <footer class="border-t mt-8 py-6 pb-24 md:pb-6 text-xs text-muted" style="border-color: var(--border-color); background-color: var(--bg-surface);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <p class="font-semibold text-sm" style="color: var(--text-primary);">CyberLab <span style="color: var(--accent);">AZ</span></p>
                <p class="mt-1">Etik kibertəhlükəsizlik təlim platforması — yalnız izolyasiyalı lablar.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                @auth
                    <a href="{{ route('review') }}" class="hover:underline">Təkrar</a>
                    <a href="{{ route('glossary') }}" class="hover:underline">Lüğət</a>
                    <a href="{{ route('cheatsheets') }}" class="hover:underline">Cheat Sheets</a>
                    <a href="{{ route('certificate.show') }}" class="hover:underline">Sertifikat</a>
                @endauth
                <a href="{{ route('openapi') }}" class="hover:underline">OpenAPI</a>
            </div>
        </div>
    </footer>

    {{-- Mobile Bottom Tab Bar (thumb-reachable, 5 primary destinations) --}}
    @auth
        <nav aria-label="Mobil alt menyu" class="mobile-bottom-nav md:hidden fixed bottom-0 left-0 right-0 z-40 grid grid-cols-5">
            <a href="{{ route('dashboard') }}" class="mobile-tab {{ request()->routeIs('dashboard') ? 'mobile-tab-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
                <span>Panel</span>
            </a>
            <a href="{{ route('roadmap') }}" class="mobile-tab {{ request()->routeIs('roadmap', 'lessons.*') ? 'mobile-tab-active' : '' }}" @if(request()->routeIs('roadmap', 'lessons.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                <span>Dərslər</span>
            </a>
            <a href="{{ route('challenges.index') }}" class="mobile-tab {{ request()->routeIs('challenges.*') ? 'mobile-tab-active' : '' }}" @if(request()->routeIs('challenges.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h14l-2 4 2 4H4v7"/></svg>
                <span>CTF</span>
            </a>
            <a href="{{ route('leaderboard') }}" class="mobile-tab {{ request()->routeIs('leaderboard') ? 'mobile-tab-active' : '' }}" @if(request()->routeIs('leaderboard')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21V11m4 10V3m4 18v-7"/></svg>
                <span>Reytinq</span>
            </a>
            <a href="{{ route('profile') }}" class="mobile-tab {{ request()->routeIs('profile', 'certificate.*') ? 'mobile-tab-active' : '' }}" @if(request()->routeIs('profile', 'certificate.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/></svg>
                <span>Profil</span>
            </a>
        </nav>
    @endauth
</body>
</html>

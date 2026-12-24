<!DOCTYPE html>
<html lang="az" data-theme="{{ auth()->user()?->theme ?? 'dark' }}" @if(auth()->check()) data-user-theme-locked="1" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CyberLab AZ — Kibertəhlükəsizlik Öyrənmə və CTF Platforması')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">Əsas məzmuna keç</a>

    <header class="site-header sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="font-bold text-base sm:text-lg tracking-tight flex items-center gap-2 shrink-0">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                      style="background: linear-gradient(135deg, var(--accent), var(--accent-2)); color: var(--accent-contrast);"
                      aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8.5-7 9-4-.5-7-4.5-7-9V7l7-4z"/>
                    </svg>
                </span>
                <span>CyberLab <span style="color: var(--accent);">AZ</span></span>
            </a>

            <nav aria-label="Əsas naviqasiya" class="hidden md:flex items-center gap-1 text-xs lg:text-sm overflow-x-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">Panel</a>
                    <a href="{{ route('roadmap') }}" class="nav-link {{ request()->routeIs('roadmap', 'lessons.*') ? 'nav-link-active' : '' }}">Yol Xəritəsi</a>
                    <a href="{{ route('challenges.index') }}" class="nav-link {{ request()->routeIs('challenges.*') ? 'nav-link-active' : '' }}">CTF</a>
                    <a href="{{ route('leaderboard') }}" class="nav-link {{ request()->routeIs('leaderboard') ? 'nav-link-active' : '' }}">Reytinq</a>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'nav-link-active' : '' }}">Hesabat</a>
                    <a href="{{ route('teams.index') }}" class="nav-link {{ request()->routeIs('teams.*') ? 'nav-link-active' : '' }}">Komanda</a>
                    <a href="{{ route('review') }}" class="nav-link {{ request()->routeIs('review') ? 'nav-link-active' : '' }}">Təkrar</a>
                    <a href="{{ route('glossary') }}" class="nav-link {{ request()->routeIs('glossary') ? 'nav-link-active' : '' }}">Lüğət</a>
                    @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                        <a href="{{ route('instructor.index') }}" class="nav-link {{ request()->routeIs('instructor.*') ? 'nav-link-active' : '' }}">Müəllim</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}">Admin</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'nav-link-active' : '' }}">Giriş</a>
                    <a href="{{ route('register') }}" class="btn-primary text-xs sm:text-sm">Qeydiyyat</a>
                @endauth
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                @auth
                    <form action="{{ route('search') }}" method="GET" class="hidden xl:flex items-center" role="search">
                        <label for="nav-search" class="sr-only">Dərs və termin axtar</label>
                        <input id="nav-search" name="q" type="search" placeholder="Axtarış..." value="{{ request('q') }}"
                               class="elevated px-3 py-1.5 rounded-lg text-xs w-36">
                    </form>
                @endauth

                <button id="theme-toggle" type="button" class="btn-secondary text-xs px-2.5 py-1.5"
                        aria-label="Açıq və qaranlıq temanı dəyiş"
                        aria-pressed="{{ (auth()->user()?->theme ?? 'dark') === 'dark' ? 'true' : 'false' }}">
                    Tema
                </button>

                @auth
                    <div class="hidden sm:flex items-center gap-1.5">
                        <a href="{{ route('profile') }}" class="btn-secondary text-xs px-2.5 py-1.5">Profil</a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-secondary text-xs px-2.5 py-1.5">Çıxış</button>
                        </form>
                    </div>
                @endauth

                <button id="mobile-menu-toggle" type="button" class="md:hidden btn-secondary text-xs px-2.5 py-1.5"
                        aria-expanded="false" aria-controls="mobile-nav" aria-label="Mobil menyunu aç">
                    Menyu
                </button>
            </div>
        </div>

        <nav id="mobile-nav" aria-label="Mobil naviqasiya" class="hidden md:hidden border-t px-4 py-3 space-y-1 text-sm" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            @auth
                <form action="{{ route('search') }}" method="GET" class="flex gap-2 mb-3" role="search">
                    <label for="mob-search" class="sr-only">Axtarış</label>
                    <input id="mob-search" name="q" type="search" placeholder="Dərs və ya termin axtar..." class="elevated px-3 py-2 rounded-lg w-full text-xs">
                    <button type="submit" class="btn-primary text-xs">Tap</button>
                </form>
                <a href="{{ route('dashboard') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Şəxsi panel (Dashboard)</a>
                <a href="{{ route('roadmap') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Yol Xəritəsi (Roadmap)</a>
                <a href="{{ route('challenges.index') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">CTF Kataloqu</a>
                <a href="{{ route('leaderboard') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Reytinq (Leaderboard)</a>
                <a href="{{ route('reports.index') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Hesabat Redaktoru</a>
                <a href="{{ route('teams.index') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Komandalar və Yarışlar</a>
                <a href="{{ route('review') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Təkrar (Spaced Repetition)</a>
                <a href="{{ route('glossary') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Lüğət (Glossary)</a>
                <a href="{{ route('cheatsheets') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Cheat Sheet Kitabxanası</a>
                <a href="{{ route('profile') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Profil və Sertifikat</a>
                @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <a href="{{ route('instructor.index') }}" class="block py-2 px-2 rounded-lg hover:opacity-80">Müəllim Paneli</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="block py-2 px-2 rounded-lg font-semibold" style="color: var(--accent);">Admin Paneli</a>
                @endif
                <form action="{{ route('auth.logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit" class="btn-secondary w-full text-sm">Çıxış</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 px-2 rounded-lg">Giriş</a>
                <a href="{{ route('register') }}" class="block py-2 px-2 rounded-lg font-semibold" style="color: var(--accent);">Qeydiyyat</a>
            @endauth
        </nav>
    </header>

    <main id="main-content" class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 py-6 sm:py-8">
        @if(session('status'))
            <div role="status" class="surface rounded-xl px-4 py-3 mb-5 text-sm font-medium flex items-start gap-2.5" style="border-color: var(--success);">
                <span class="shrink-0 mt-0.5" style="color: var(--success);" aria-hidden="true">✓</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="surface rounded-xl px-4 py-3 mb-5 text-sm" style="border-color: var(--danger);">
                <p class="font-semibold mb-1" style="color: var(--danger);">Xəta baş verdi:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t mt-12 py-6 text-xs text-muted" style="border-color: var(--border-color); background-color: var(--bg-header);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <p class="font-semibold text-sm" style="color: var(--text-primary);">CyberLab <span style="color: var(--accent);">AZ</span></p>
                <p class="mt-0.5">Etik kibertəhlükəsizlik təlim platforması — yalnız izolyasiyalı lablar daxilində.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                @auth
                    <a href="{{ route('roadmap') }}" class="hover:underline">Yol Xəritəsi</a>
                    <a href="{{ route('challenges.index') }}" class="hover:underline">CTF</a>
                    <a href="{{ route('leaderboard') }}" class="hover:underline">Reytinq</a>
                    <a href="{{ route('cheatsheets') }}" class="hover:underline">Cheat Sheets</a>
                    <a href="{{ route('certificate.show') }}" class="hover:underline">Sertifikat</a>
                @endauth
                <a href="{{ route('openapi') }}" class="hover:underline">OpenAPI</a>
            </div>
        </div>
    </footer>
</body>
</html>

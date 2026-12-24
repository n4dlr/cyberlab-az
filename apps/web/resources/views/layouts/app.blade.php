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

    <header class="surface sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-3 sm:px-6 py-3 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="font-bold text-lg tracking-tight flex items-center gap-2 shrink-0">
                <span class="inline-block w-3 h-3 rounded-full" style="background: var(--accent);" aria-hidden="true"></span>
                <span>CyberLab AZ</span>
            </a>

            <nav aria-label="Əsas naviqasiya" class="hidden md:flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:underline">Panel (Dashboard)</a>
                    <a href="{{ route('roadmap') }}" class="hover:underline">Yol Xəritəsi (Roadmap)</a>
                    <a href="{{ route('challenges.index') }}" class="hover:underline">CTF</a>
                    <a href="{{ route('leaderboard') }}" class="hover:underline">Reytinq</a>
                    <a href="{{ route('reports.index') }}" class="hover:underline">Hesabat</a>
                    <a href="{{ route('teams.index') }}" class="hover:underline">Komanda</a>
                    <a href="{{ route('review') }}" class="hover:underline">Təkrar</a>
                    <a href="{{ route('glossary') }}" class="hover:underline">Lüğət</a>
                    @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                        <a href="{{ route('instructor.index') }}" class="hover:underline">Müəllim</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="hover:underline font-semibold">Admin</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Giriş</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm">Qeydiyyat</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <form action="{{ route('search') }}" method="GET" class="hidden lg:flex items-center gap-1" role="search">
                        <label for="nav-search" class="sr-only">Dərs və termin axtar</label>
                        <input id="nav-search" name="q" type="search" placeholder="Axtarış..." value="{{ request('q') }}"
                               class="elevated px-2.5 py-1.5 rounded text-sm w-40">
                    </form>
                @endauth

                <button id="theme-toggle" type="button" class="btn-secondary text-xs sm:text-sm"
                        aria-label="Açıq və qaranlıq temanı dəyiş"
                        aria-pressed="{{ (auth()->user()?->theme ?? 'dark') === 'dark' ? 'true' : 'false' }}">
                    Tema
                </button>

                @auth
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="{{ route('profile') }}" class="btn-secondary text-xs sm:text-sm">Profil</a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-secondary text-xs sm:text-sm">Çıxış</button>
                        </form>
                    </div>
                @endauth

                <button id="mobile-menu-toggle" type="button" class="md:hidden btn-secondary text-xs"
                        aria-expanded="false" aria-controls="mobile-nav" aria-label="Mobil menyunu aç">
                    Menyu
                </button>
            </div>
        </div>

        <nav id="mobile-nav" aria-label="Mobil naviqasiya" class="hidden md:hidden border-t px-4 py-3 space-y-2 text-sm" style="border-color: var(--border-color);">
            @auth
                <form action="{{ route('search') }}" method="GET" class="flex gap-2 mb-2" role="search">
                    <label for="mob-search" class="sr-only">Axtarış</label>
                    <input id="mob-search" name="q" type="search" placeholder="Dərs və ya termin axtar..." class="elevated px-3 py-2 rounded w-full">
                    <button type="submit" class="btn-primary text-xs">Tap</button>
                </form>
                <a href="{{ route('dashboard') }}" class="block py-1">Şəxsi panel (Dashboard)</a>
                <a href="{{ route('roadmap') }}" class="block py-1">Yol Xəritəsi (Roadmap)</a>
                <a href="{{ route('challenges.index') }}" class="block py-1">CTF Kataloqu</a>
                <a href="{{ route('leaderboard') }}" class="block py-1">Reytinq (Leaderboard)</a>
                <a href="{{ route('reports.index') }}" class="block py-1">Hesabat Redaktoru</a>
                <a href="{{ route('teams.index') }}" class="block py-1">Komandalar və Yarışlar</a>
                <a href="{{ route('review') }}" class="block py-1">Təkrar (Spaced Repetition)</a>
                <a href="{{ route('glossary') }}" class="block py-1">Lüğət (Glossary)</a>
                <a href="{{ route('cheatsheets') }}" class="block py-1">Cheat Sheet Kitabxanası</a>
                <a href="{{ route('profile') }}" class="block py-1">Profil və Tənzimləmələr</a>
                @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <a href="{{ route('instructor.index') }}" class="block py-1">Müəllim Paneli</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="block py-1 font-semibold">Admin Paneli</a>
                @endif
                <form action="{{ route('auth.logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit" class="btn-secondary w-full text-sm">Çıxış</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-1">Giriş</a>
                <a href="{{ route('register') }}" class="block py-1">Qeydiyyat</a>
            @endauth
        </nav>
    </header>

    <main id="main-content" class="flex-1 max-w-6xl w-full mx-auto px-3 sm:px-6 py-6">
        @if(session('status'))
            <div role="status" class="surface rounded-lg p-3 mb-4 text-sm font-medium" style="border-color: var(--success);">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="surface rounded-lg p-3 mb-4 text-sm" style="border-color: var(--danger);">
                <p class="font-semibold mb-1">Xəta baş verdi:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="surface border-t mt-8 py-4 text-xs text-muted">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row justify-between gap-2">
            <span>CyberLab AZ — Etik kibertəhlükəsizlik təlim platforması (yalnız izolyasiyalı lablar)</span>
            <span>Bütün interfeys Azərbaycan dilindədir</span>
        </div>
    </footer>
</body>
</html>

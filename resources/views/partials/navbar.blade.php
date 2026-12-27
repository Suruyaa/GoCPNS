@php
    $navItems = [
        ['label' => 'Peta Misi', 'route' => 'quest-map', 'active' => request()->routeIs('quest-map', 'category.*', 'quiz.*')],
        ['label' => 'Tryout CAT', 'route' => 'tryout.lobby', 'active' => request()->routeIs('tryout.*')],
        ['label' => 'Materi', 'route' => 'materials.index', 'active' => request()->routeIs('materials.*')],
        ['label' => 'Arsip CPNS', 'route' => 'library.index', 'active' => request()->routeIs('library.*')],
        ['label' => 'Passing Grade', 'route' => 'passing-grade', 'active' => request()->routeIs('passing-grade')],
        ['label' => 'Peringkat', 'route' => 'leaderboard', 'active' => request()->routeIs('leaderboard')],
    ];
@endphp

<header class="sticky top-0 z-40 bg-[#F6F5EF] border-b-2 border-[#D4DCE6]" x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-[72px] flex items-center justify-between gap-4">
            {{-- Brand Logo C --}}
            <a href="{{ route('home') }}" class="shrink-0 py-1" aria-label="Beranda GoCPNS">
                <x-logo size="md" :show-wordmark="true" />
            </a>

            {{-- Primary Desktop Navigation --}}
            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="px-3 py-2 rounded-[10px] text-sm font-bold transition-colors {{ $item['active'] ? 'bg-[#1E3A5F] text-white' : 'text-[#162231] hover:bg-[#EAECE4]' }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Right Actions & Game HUD --}}
            <div class="flex items-center gap-2.5">
                <div class="hidden md:block">
                    @include('partials.game-hud')
                </div>

                @auth
                    <a
                        href="{{ route('profile') }}"
                        class="btn-tactile btn-surface btn-sm"
                        aria-label="Buka profil {{ auth()->user()->name }}"
                    >
                        <span class="max-w-[110px] truncate">{{ auth()->user()->username ?? auth()->user()->name }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-tactile btn-surface btn-sm">
                        Masuk
                    </a>
                    <a href="{{ route('tryout.lobby') }}" class="hidden xl:inline-flex btn-tactile btn-crimson btn-sm">
                        Mulai Tryout
                    </a>
                @endauth

                {{-- Tablet/Mobile Drawer Trigger --}}
                <button
                    type="button"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-[12px] border-2 border-[#D4DCE6] bg-white text-[#162231] shadow-[0_3px_0_#D4DCE6] active:translate-y-[2px]"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                    aria-controls="mobile-header-drawer"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Expandable Tablet/Mobile Menu --}}
    <div
        id="mobile-header-drawer"
        x-show="mobileMenuOpen"
        x-cloak
        class="lg:hidden border-t-2 border-[#D4DCE6] bg-[#FFFFFF] px-4 py-4 space-y-3"
    >
        <div class="md:hidden pb-2 border-b border-[#EAECE4]">
            @include('partials.game-hud')
        </div>

        <nav aria-label="Menu navigasi seluler" class="grid grid-cols-2 gap-2">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="min-h-[44px] px-3 py-2.5 rounded-[10px] border-2 text-sm font-bold flex items-center {{ $item['active'] ? 'bg-[#1E3A5F] border-[#132742] text-white' : 'bg-[#F6F5EF] border-[#D4DCE6] text-[#162231]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="pt-2 border-t border-[#EAECE4] flex flex-wrap gap-2">
            @auth
                <a href="{{ route('profile') }}" class="btn-tactile btn-indigo btn-sm flex-1">Profil &amp; Riwayat</a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="btn-tactile btn-surface btn-sm w-full">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-tactile btn-surface btn-sm flex-1">Masuk</a>
                <a href="{{ route('register') }}" class="btn-tactile btn-indigo btn-sm flex-1">Buat Akun Gratis</a>
            @endauth
        </div>
    </div>
</header>

@php
    $mobileTabs = [
        [
            'label' => 'Beranda',
            'route' => 'home',
            'active' => request()->routeIs('home'),
            'icon' => 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z',
        ],
        [
            'label' => 'Misi',
            'route' => 'quest-map',
            'active' => request()->routeIs('quest-map', 'category.*', 'quiz.*'),
            'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.447 2.724A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7',
        ],
        [
            'label' => 'Tryout',
            'route' => 'tryout.lobby',
            'active' => request()->routeIs('tryout.*'),
            'icon' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label' => 'Arsip',
            'route' => 'library.index',
            'active' => request()->routeIs('library.*', 'materials.*'),
            'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'label' => 'Peringkat',
            'route' => 'leaderboard',
            'active' => request()->routeIs('leaderboard', 'profile'),
            'icon' => 'M8 21h8m-4-4v4m-5-9V5h10v7a5 5 0 01-10 0zm-3-5h3v4a3 3 0 01-3-3V7zm16 0h-3v4a3 3 0 003-3V7z',
        ],
    ];
@endphp

<nav
    aria-label="Navigasi bawah seluler"
    class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-[#FFFFFF] border-t-2 border-[#D4DCE6] mobile-nav-bar"
>
    <ul class="grid grid-cols-5">
        @foreach ($mobileTabs as $tab)
            <li>
                <a
                    href="{{ route($tab['route']) }}"
                    class="min-h-[56px] flex flex-col items-center justify-center gap-0.5 px-1 pt-1.5 pb-1 text-[11px] font-bold transition-colors {{ $tab['active'] ? 'text-[#1E3A5F]' : 'text-[#4C5B6E]' }}"
                    @if ($tab['active']) aria-current="page" @endif
                >
                    <span class="w-8 h-7 rounded-[8px] flex items-center justify-center {{ $tab['active'] ? 'bg-[#E8EFF7] text-[#1E3A5F]' : '' }}">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $tab['icon'] }}" />
                        </svg>
                    </span>
                    <span class="truncate">{{ $tab['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>

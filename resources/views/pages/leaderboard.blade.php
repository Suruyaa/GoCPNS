@extends('layouts.app')

@section('content')
    @php
        $activePeriod = $period ?? 'all';
        $podiumList = $podium ?? collect();
        $entryList = $entries ?? collect();
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Peringkat Pejuang CPNS'],
        ]" />

        {{-- Header & Period Switcher --}}
        <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-hero-stagger>
            <div class="space-y-2">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                    Papan Peringkat Pejuang CPNS
                </h1>
                <p class="text-base text-[#4C5B6E]">
                    Peringkat berdasarkan perolehan XP dari stage latihan dan simulasi Tryout CAT BKN yang telah selesai.
                </p>
            </div>

            <nav class="inline-flex gap-1.5 p-1.5 rounded-[14px] bg-[#EAECE4] border-2 border-[#D4DCE6]" aria-label="Periode papan peringkat">
                <a
                    href="{{ route('leaderboard', ['periode' => 'all']) }}"
                    @if ($activePeriod === 'all') aria-current="page" @endif
                    class="min-h-[44px] px-4 py-2 rounded-[10px] text-sm font-extrabold inline-flex items-center {{ $activePeriod === 'all' ? 'bg-[#1E3A5F] text-white' : 'text-[#162231] hover:bg-white/70' }}"
                >
                    Global
                </a>
                <a
                    href="{{ route('leaderboard', ['periode' => 'weekly']) }}"
                    @if ($activePeriod === 'weekly') aria-current="page" @endif
                    class="min-h-[44px] px-4 py-2 rounded-[10px] text-sm font-extrabold inline-flex items-center {{ $activePeriod === 'weekly' ? 'bg-[#1E3A5F] text-white' : 'text-[#162231] hover:bg-white/70' }}"
                >
                    7 Hari Terakhir
                </a>
            </nav>
        </header>

        {{-- Current User Highlight --}}
        @if (!empty($currentUserEntry))
            <div class="rounded-[16px] border-2 border-[#1E3A5F] bg-[#E8EFF7] p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="font-counter px-3 py-1.5 rounded-[10px] bg-[#1E3A5F] text-white font-extrabold text-sm">
                        #{{ $currentUserEntry['rank'] }}
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#4C5B6E]">Posisi Kamu Saat Ini</p>
                        <p class="text-base font-extrabold text-[#162231]">{{ $currentUserEntry['name'] }} ({{ $currentUserEntry['rank_title'] }})</p>
                    </div>
                </div>
                <span class="font-counter text-lg font-extrabold text-[#1E3A5F]">
                    {{ number_format((int) $currentUserEntry['xp'], 0, ',', '.') }} XP
                </span>
            </div>
        @endif

        @if ($entryList->isEmpty())
            <div class="panel-static p-10 text-center space-y-3">
                <p class="text-lg font-extrabold text-[#162231]">Belum ada peserta pada periode ini.</p>
                <p class="text-sm text-[#4C5B6E]">Jadilah pejuang pertama yang menyelesaikan latihan atau Tryout CAT untuk mengisi posisi #1!</p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <x-tactile-button :href="route('quest-map')" variant="indigo">Mulai Peta Misi</x-tactile-button>
                    <x-tactile-button :href="route('tryout.lobby')" variant="crimson">Mulai Tryout CAT</x-tactile-button>
                </div>
            </div>
        @else
            {{-- Top 3 Podium --}}
            @if ($podiumList->isNotEmpty())
                <section aria-label="Tiga peringkat teratas" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end" data-reveal-group>
                    @foreach ($podiumList as $idx => $top)
                        @php
                            $rank = (int) $top['rank'];
                            $isFirst = $rank === 1;
                            $orderClass = match ($rank) {
                                1 => 'md:order-2',
                                2 => 'md:order-1',
                                default => 'md:order-3',
                            };
                        @endphp
                        <article class="{{ $orderClass }} rounded-[18px] border-2 p-6 text-center space-y-3 {{ $isFirst ? 'bg-[#FDF5DF] border-[#D99B16] shadow-[0_5px_0_#A67308] md:py-8' : 'bg-white border-[#D4DCE6] shadow-[0_4px_0_#D4DCE6]' }}">
                            <div
                                class="font-counter inline-flex items-center justify-center w-12 h-12 rounded-[12px] border-2 text-lg font-extrabold {{ $isFirst ? 'bg-[#D99B16] border-[#A67308] text-[#162231]' : 'bg-[#1E3A5F] border-[#132742] text-white' }}"
                                @if ($isFirst) data-float data-float-distance="5" data-float-duration="3.2" @endif
                            >
                                #{{ $rank }}
                            </div>
                            <div>
                                <h2 class="text-lg font-extrabold text-[#162231] truncate">{{ $top['name'] }}</h2>
                                <p class="text-xs font-bold text-[#4C5B6E]">{{ '@' . $top['username'] }} &middot; {{ $top['rank_title'] }}</p>
                            </div>
                            <p class="font-counter text-2xl font-extrabold text-[#1E3A5F]" data-count-up="{{ (int) $top['xp'] }}" data-count-suffix=" XP" data-count-format="id">
                                {{ number_format((int) $top['xp'], 0, ',', '.') }} XP
                            </p>
                            <div class="flex items-center justify-center gap-3 text-xs font-bold text-[#4C5B6E]">
                                <span class="font-counter">Lv.{{ $top['level'] }}</span>
                                <span class="font-counter">Streak {{ $top['current_streak'] }}h</span>
                                <span class="font-counter">{{ $top['attempts_count'] }} sesi</span>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif

            {{-- Full Leaderboard Table --}}
            <section class="panel-static overflow-hidden" data-reveal>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-[#D4DCE6] bg-[#F6F5EF] text-[#162231]">
                                <th class="py-3.5 px-4 font-extrabold w-16">Rank</th>
                                <th class="py-3.5 px-4 font-extrabold">Pejuang</th>
                                <th class="py-3.5 px-4 font-extrabold">Pangkat ASN</th>
                                <th class="py-3.5 px-4 font-extrabold">Streak</th>
                                <th class="py-3.5 px-4 font-extrabold">Sesi</th>
                                <th class="py-3.5 px-4 font-extrabold text-right">XP {{ $activePeriod === 'weekly' ? 'Mingguan' : 'Total' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECE4]">
                            @foreach ($entryList as $row)
                                @php
                                    $isMe = auth()->check() && (int) auth()->id() === (int) $row['user_id'];
                                @endphp
                                <tr class="{{ $isMe ? 'bg-[#E8EFF7]/70' : 'hover:bg-[#F6F5EF]/60' }}">
                                    <td class="py-3.5 px-4 font-counter font-extrabold text-[#162231]">
                                        #{{ $row['rank'] }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-extrabold text-[#162231]">
                                            {{ $row['name'] }}
                                            @if ($isMe)
                                                <span class="ml-1.5 px-2 py-0.5 rounded bg-[#1E3A5F] text-white text-[10px]">Kamu</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-[#4C5B6E]">{{ '@' . $row['username'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-semibold text-[#162231]">{{ $row['rank_title'] }}</span>
                                        <span class="font-counter text-xs font-bold text-[#4C5B6E] ml-1">Lv.{{ $row['level'] }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-counter font-bold text-[#921D1D]">
                                        {{ $row['current_streak'] }}h
                                    </td>
                                    <td class="py-3.5 px-4 font-counter font-bold text-[#4C5B6E]">
                                        {{ $row['attempts_count'] }}
                                    </td>
                                    <td class="py-3.5 px-4 font-counter font-extrabold text-[#1E3A5F] text-right">
                                        {{ number_format((int) $row['xp'], 0, ',', '.') }} XP
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection

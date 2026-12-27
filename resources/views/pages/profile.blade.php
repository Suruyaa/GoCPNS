@extends('layouts.app')

@section('content')
    @php
        $progress = $xpProgress ?? [
            'level' => 1,
            'rank_title' => 'Calon Pejuang',
            'current_xp' => 0,
            'xp_in_level' => 0,
            'xp_needed' => 250,
            'progress_percent' => 0,
        ];
        $profileStats = $stats ?? [];
        $badgeList = $allBadges ?? collect();
        $unlockedIds = $unlockedBadgeIds ?? [];
        $attemptHistory = $attempts ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil Pejuang'],
        ]" />

        {{-- Guest Upgrade Banner --}}
        @if (!empty($isGuest))
            <div class="rounded-[18px] border-2 border-[#D99B16] bg-[#FDF5DF] p-5 sm:p-6 shadow-[0_4px_0_#A67308] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-xs font-extrabold text-[#7C5300] uppercase">Mode Tamu Aktif</p>
                    <h2 class="text-lg font-extrabold text-[#162231]">Klaim progres latihanmu ke akun permanen</h2>
                    <p class="text-sm text-[#4C5B6E]">Daftar akun gratis atau masuk agar XP, lencana, dan riwayat Tryout CAT milikmu tampil di Papan Peringkat.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <x-tactile-button :href="route('register')" variant="crimson" size="sm">Daftar Gratis</x-tactile-button>
                    <x-tactile-button :href="route('login')" variant="surface" size="sm">Masuk</x-tactile-button>
                </div>
            </div>
        @endif

        {{-- Player Identity & XP Progress Card --}}
        <section class="card-indigo-panel p-6 sm:p-9 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center" data-hero-stagger>
            <div class="lg:col-span-7 space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="font-counter px-3.5 py-1.5 rounded-[10px] bg-[#D99B16] text-[#162231] text-sm font-extrabold" data-float data-float-distance="4" data-float-duration="3.2">
                        LEVEL <span data-count-up="{{ (int) $progress['level'] }}">{{ (int) $progress['level'] }}</span>
                    </span>
                    <span class="text-sm font-bold text-[#FDF5DF]">
                        {{ $progress['rank_title'] }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-white">
                    {{ $user ? $user->name : 'Pejuang Mode Tamu' }}
                </h1>

                @if ($user)
                    <p class="text-sm text-[#E8EFF7]">{{ '@' . $user->username }} &middot; {{ $user->email }}</p>
                @endif

                <div class="space-y-2 max-w-xl">
                    <div class="flex items-center justify-between text-xs font-bold text-[#E8EFF7]">
                        <span>Progres Level {{ (int) $progress['level'] + 1 }}</span>
                        <span class="font-counter" data-count-up="{{ (int) $progress['current_xp'] }}" data-count-suffix=" XP Total" data-count-format="id">{{ number_format((int) $progress['current_xp'], 0, ',', '.') }} XP Total</span>
                    </div>
                    <div class="h-3.5 rounded-full bg-[#132742] border border-[#D99B16]/50 overflow-hidden">
                        <div class="h-full rounded-full bg-[#D99B16]" data-xp-bar="{{ (int) $progress['progress_percent'] }}" style="width: {{ max(4, (int) $progress['progress_percent']) }}%"></div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                <div class="rounded-[14px] bg-[#132742] border border-white/15 p-4">
                    <p class="text-xs font-semibold text-[#E8EFF7]">Sesi Selesai</p>
                    <p class="font-counter text-2xl font-extrabold text-white mt-1" data-count-up="{{ (int) ($profileStats['total_attempts'] ?? 0) }}">{{ (int) ($profileStats['total_attempts'] ?? 0) }}</p>
                </div>
                <div class="rounded-[14px] bg-[#132742] border border-white/15 p-4">
                    <p class="text-xs font-semibold text-[#E8EFF7]">Skor CAT Terbaik</p>
                    <p class="font-counter text-2xl font-extrabold text-[#D99B16] mt-1" data-count-up="{{ (int) ($profileStats['best_tryout_score'] ?? 0) }}">{{ (int) ($profileStats['best_tryout_score'] ?? 0) }}</p>
                </div>
                <div class="rounded-[14px] bg-[#132742] border border-white/15 p-4">
                    <p class="text-xs font-semibold text-[#E8EFF7]">Streak Harian</p>
                    <p class="font-counter text-2xl font-extrabold text-white mt-1" data-count-up="{{ (int) ($profileStats['current_streak'] ?? 0) }}" data-count-suffix="h">{{ (int) ($profileStats['current_streak'] ?? 0) }}h</p>
                </div>
                <div class="rounded-[14px] bg-[#132742] border border-white/15 p-4">
                    <p class="text-xs font-semibold text-[#E8EFF7]">Lulus Passing Grade</p>
                    <p class="font-counter text-2xl font-extrabold text-[#4ADE80] mt-1" data-count-up="{{ (int) ($profileStats['tryout_passed'] ?? 0) }}" data-count-suffix="x">{{ (int) ($profileStats['tryout_passed'] ?? 0) }}x</p>
                </div>

                @auth
                    <div class="col-span-2 pt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-tactile btn-surface btn-sm w-full">Keluar dari Akun</button>
                        </form>
                    </div>
                @endauth
            </div>
        </section>

        {{-- Badge Cabinet --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-2xl font-extrabold text-[#162231]">Lemari Lencana Pencapaian</h2>
                <span class="font-counter text-sm font-bold text-[#1E3A5F]">
                    <span data-count-up="{{ count($unlockedIds) }}">{{ count($unlockedIds) }}</span> / {{ $badgeList->count() }} Terbuka
                </span>
            </div>

            @if ($badgeList->isEmpty())
                <div class="panel-static p-6 text-sm text-[#4C5B6E]">Katalog lencana belum tersedia.</div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-reveal-group>
                    @foreach ($badgeList as $badge)
                        @php
                            $isEarned = in_array((int) $badge->id, $unlockedIds, true);
                        @endphp
                        <x-badge-chip
                            :name="$badge->name"
                            :description="$badge->description"
                            :earned="$isEarned"
                            :xp-bonus="$badge->xp_bonus"
                        />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Attempt History --}}
        <section class="panel-static p-6 sm:p-8 space-y-4" data-reveal>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-extrabold text-[#162231]">Riwayat Latihan &amp; Tryout CAT</h2>
                <div class="flex gap-2">
                    <x-tactile-button :href="route('quest-map')" variant="indigo" size="sm">Peta Misi</x-tactile-button>
                    <x-tactile-button :href="route('tryout.lobby')" variant="crimson" size="sm">Tryout CAT</x-tactile-button>
                </div>
            </div>

            @if ($attemptHistory->isEmpty())
                <div class="rounded-[12px] bg-[#F6F5EF] border border-[#EAECE4] p-8 text-center space-y-2">
                    <p class="text-base font-extrabold text-[#162231]">Belum ada riwayat sesi latihan.</p>
                    <p class="text-sm text-[#4C5B6E]">Mulai satu stage di Peta Misi atau kerjakan Tryout CAT untuk mulai mengumpulkan XP.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-[#D4DCE6] bg-[#F6F5EF] text-[#162231]">
                                <th class="py-3 px-4 font-extrabold">Waktu</th>
                                <th class="py-3 px-4 font-extrabold">Mode / Topik</th>
                                <th class="py-3 px-4 font-extrabold">Skor</th>
                                <th class="py-3 px-4 font-extrabold">XP</th>
                                <th class="py-3 px-4 font-extrabold">Status</th>
                                <th class="py-3 px-4 font-extrabold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECE4]">
                            @foreach ($attemptHistory as $att)
                                <tr>
                                    <td class="py-3 px-4 text-xs font-semibold text-[#4C5B6E]">
                                        {{ $att->started_at ? $att->started_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-[#162231]">
                                        @if ($att->isTryout())
                                            Tryout CAT SKD (110 Soal)
                                        @else
                                            {{ $att->topic?->category?->short_name ?? 'Stage' }}: {{ $att->topic?->name ?? 'Latihan Topik' }}
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-counter font-extrabold text-[#1E3A5F]">
                                        {{ (int) $att->score_total }}
                                    </td>
                                    <td class="py-3 px-4 font-counter font-bold text-[#7C5300]">
                                        +{{ (int) $att->xp_earned }} XP
                                    </td>
                                    <td class="py-3 px-4">
                                        @if (!$att->isCompleted())
                                            <span class="px-2.5 py-1 rounded-[6px] bg-[#FDF5DF] text-[#7C5300] text-xs font-extrabold">Berjalan</span>
                                        @elseif ($att->isTryout())
                                            <span class="px-2.5 py-1 rounded-[6px] text-xs font-extrabold {{ $att->passed_passing_grade ? 'bg-[#E8F7EE] text-[#0F5E2C]' : 'bg-[#FCECEC] text-[#921D1D]' }}">
                                                {{ $att->passed_passing_grade ? 'Lulus PG' : 'Belum Lulus PG' }}
                                            </span>
                                        @else
                                            <span class="font-counter px-2.5 py-1 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F] text-xs font-extrabold">
                                                {{ (int) $att->stars }} Bintang
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if ($att->isTryout())
                                            <a href="{{ $att->isCompleted() ? route('tryout.result', $att) : route('tryout.arena', $att) }}" class="font-extrabold text-[#1E3A5F] hover:underline">
                                                {{ $att->isCompleted() ? 'Hasil' : 'Lanjut' }}
                                            </a>
                                        @else
                                            <a href="{{ $att->isCompleted() ? route('quiz.result', $att) : route('quiz.play', $att) }}" class="font-extrabold text-[#1E3A5F] hover:underline">
                                                {{ $att->isCompleted() ? 'Hasil' : 'Lanjut' }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection

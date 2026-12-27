@extends('layouts.app')

@section('content')
    @php
        $specs = $tryoutSpecs ?? [
            'total_questions' => 110,
            'duration_minutes' => 100,
            'composition' => [
                ['short' => 'TWK', 'name' => 'Tes Wawasan Kebangsaan', 'count' => 30, 'passing_grade' => 65, 'max_score' => 150],
                ['short' => 'TIU', 'name' => 'Tes Intelegensia Umum', 'count' => 35, 'passing_grade' => 80, 'max_score' => 175],
                ['short' => 'TKP', 'name' => 'Tes Karakteristik Pribadi', 'count' => 45, 'passing_grade' => 166, 'max_score' => 225],
            ],
        ];
        $history = $recentTryouts ?? collect();
        $faqList = $faqs ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-10">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Tryout CAT CPNS'],
        ]" />

        {{-- Active Tryout Resume Banner --}}
        @if (!empty($activeTryout))
            <div class="rounded-[18px] border-2 border-[#D99B16] bg-[#FDF5DF] p-5 sm:p-6 shadow-[0_4px_0_#A67308] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold text-[#7C5300] uppercase">Sesi Tryout Sedang Berjalan</p>
                    <h2 class="text-lg font-extrabold text-[#162231]">Kamu masih memiliki sesi Tryout CAT yang belum diselesaikan</h2>
                    <p class="text-sm text-[#4C5B6E]">Lanjutkan sebelum batas waktu server berakhir agar jawabanmu tersimpan.</p>
                </div>
                <x-tactile-button :href="route('tryout.arena', $activeTryout)" variant="gold" size="lg" class="shrink-0">
                    Lanjutkan Tryout
                </x-tactile-button>
            </div>
        @endif

        {{-- Main Lobby Hero --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 card-indigo-panel p-6 sm:p-9 space-y-6" data-hero-stagger>
                <div class="space-y-3">
                    <span class="font-counter inline-flex items-center gap-2 px-3 py-1.5 rounded-[8px] bg-[#132742] border border-[#D99B16]/50 text-[#D99B16] text-xs font-bold" data-float data-float-distance="4" data-float-duration="3.3">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        <span>STANDAR CAT BKN &middot; {{ $specs['total_questions'] }} SOAL &middot; {{ $specs['duration_minutes'] }} MENIT</span>
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                        Simulasi Tryout CAT SKD CPNS Resmi
                    </h1>
                    <p class="text-sm sm:text-base text-[#E8EFF7] reading-measure">
                        Uji kesiapan menghadapi ujian Computer Assisted Test (CAT) BKN dengan timer terverifikasi server, fitur tandai ragu-ragu, peta nomor 1 sampai 110, dan evaluasi Passing Grade otomatis.
                    </p>
                </div>

                {{-- Composition Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach ($specs['composition'] as $part)
                        <div class="rounded-[14px] bg-[#132742] border-2 border-[#D99B16]/35 p-4">
                            <p class="text-xs font-bold text-[#E8EFF7]">{{ $part['short'] }}</p>
                            <p class="font-counter text-2xl font-extrabold text-white mt-1"><span data-count-up="{{ (int) $part['count'] }}">{{ $part['count'] }}</span> soal</p>
                            <p class="mt-1 text-xs font-semibold text-[#D99B16]">
                                Min {{ $part['passing_grade'] }} / {{ $part['max_score'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <form method="POST" action="{{ route('tryout.start') }}">
                        @csrf
                        <x-tactile-button type="submit" variant="crimson" size="lg">
                            Mulai Simulasi Tryout CAT Sekarang
                        </x-tactile-button>
                    </form>
                    <x-tactile-button :href="route('passing-grade')" variant="gold" size="lg">
                        Cek Aturan Passing Grade
                    </x-tactile-button>
                </div>
            </div>

            {{-- Rules & Keyboard Guide --}}
            <div class="lg:col-span-5 space-y-5" data-hero-stagger>
                <div class="panel-static p-6 space-y-4">
                    <h2 class="text-lg font-extrabold text-[#162231]">Tata Tertib &amp; Mekanik Ujian</h2>
                    <ul class="space-y-3 text-sm text-[#162231]">
                        <li class="flex items-start gap-2.5">
                            <span class="font-counter shrink-0 w-6 h-6 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F] font-extrabold text-xs flex items-center justify-center">1</span>
                            <span><strong>TWK &amp; TIU:</strong> Benar +5 poin, salah atau kosong 0 poin.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-counter shrink-0 w-6 h-6 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F] font-extrabold text-xs flex items-center justify-center">2</span>
                            <span><strong>TKP:</strong> Skala bobot 1 sampai 5 untuk setiap pilihan, kosong 0 poin.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-counter shrink-0 w-6 h-6 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F] font-extrabold text-xs flex items-center justify-center">3</span>
                            <span><strong>Anti-Curang:</strong> Pembahasan dan kunci jawaban baru terbuka setelah lembar jawaban dikumpulkan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-counter shrink-0 w-6 h-6 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F] font-extrabold text-xs flex items-center justify-center">4</span>
                            <span><strong>Hadiah XP:</strong> +150 XP penyelesaian ditambah bonus +200 XP jika Lulus Passing Grade BKN.</span>
                        </li>
                    </ul>
                </div>

                <div class="panel-static p-6 space-y-3">
                    <h2 class="text-base font-extrabold text-[#162231]">Pintasan Keyboard Desktop</h2>
                    <div class="grid grid-cols-2 gap-2.5 text-xs font-semibold text-[#4C5B6E]">
                        <div class="p-2.5 rounded-[10px] bg-[#F6F5EF] border border-[#EAECE4]">
                            <kbd class="font-counter font-extrabold text-[#162231]">A - E</kbd> Pilih opsi
                        </div>
                        <div class="p-2.5 rounded-[10px] bg-[#F6F5EF] border border-[#EAECE4]">
                            <kbd class="font-counter font-extrabold text-[#162231]">R</kbd> Tandai ragu-ragu
                        </div>
                        <div class="p-2.5 rounded-[10px] bg-[#F6F5EF] border border-[#EAECE4]">
                            <kbd class="font-counter font-extrabold text-[#162231]">&larr; / &rarr;</kbd> Pindah soal
                        </div>
                        <div class="p-2.5 rounded-[10px] bg-[#F6F5EF] border border-[#EAECE4]">
                            <kbd class="font-counter font-extrabold text-[#162231]">Esc</kbd> Tutup modal
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Recent Tryout History --}}
        <section class="panel-static p-6 sm:p-8 space-y-4" data-reveal>
            <h2 class="text-xl font-extrabold text-[#162231]">Riwayat Tryout Terakhir Kamu</h2>

            @if ($history->isEmpty())
                <div class="rounded-[12px] bg-[#F6F5EF] border border-[#EAECE4] p-6 text-center text-sm text-[#4C5B6E]">
                    Belum ada riwayat Tryout CAT. Klik tombol mulai di atas untuk mengerjakan simulasi pertamamu.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-[#D4DCE6] bg-[#F6F5EF] text-[#162231]">
                                <th class="py-3 px-4 font-extrabold">Tanggal</th>
                                <th class="py-3 px-4 font-extrabold">TWK</th>
                                <th class="py-3 px-4 font-extrabold">TIU</th>
                                <th class="py-3 px-4 font-extrabold">TKP</th>
                                <th class="py-3 px-4 font-extrabold">Total</th>
                                <th class="py-3 px-4 font-extrabold">Status</th>
                                <th class="py-3 px-4 font-extrabold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECE4]">
                            @foreach ($history as $item)
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-[#162231]">
                                        {{ $item->started_at ? $item->started_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 font-counter font-bold">{{ (int) $item->score_twk }}</td>
                                    <td class="py-3 px-4 font-counter font-bold">{{ (int) $item->score_tiu }}</td>
                                    <td class="py-3 px-4 font-counter font-bold">{{ (int) $item->score_tkp }}</td>
                                    <td class="py-3 px-4 font-counter font-extrabold text-[#1E3A5F]">{{ (int) $item->score_total }}</td>
                                    <td class="py-3 px-4">
                                        @if (!$item->isCompleted())
                                            <span class="px-2.5 py-1 rounded-[6px] bg-[#FDF5DF] text-[#7C5300] text-xs font-extrabold">Berjalan</span>
                                        @elseif ($item->passed_passing_grade)
                                            <span class="px-2.5 py-1 rounded-[6px] bg-[#E8F7EE] text-[#0F5E2C] text-xs font-extrabold">Lulus PG</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-[6px] bg-[#FCECEC] text-[#921D1D] text-xs font-extrabold">Belum Lulus</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if (!$item->isCompleted())
                                            <a href="{{ route('tryout.arena', $item) }}" class="font-extrabold text-[#1E3A5F] hover:underline">Lanjutkan</a>
                                        @else
                                            <a href="{{ route('tryout.result', $item) }}" class="font-extrabold text-[#1E3A5F] hover:underline">Lihat Hasil</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- FAQ --}}
        @if ($faqList->isNotEmpty())
            <section class="max-w-4xl" x-data="faqAccordion(0)">
                <h2 class="text-2xl font-extrabold text-[#162231] mb-5">Pertanyaan Seputar Tryout CAT BKN</h2>
                <div class="space-y-3" data-reveal-group>
                    @foreach ($faqList as $idx => $faq)
                        <div class="panel-static overflow-hidden">
                            <button
                                type="button"
                                class="w-full text-left px-5 py-4 flex items-center justify-between gap-4 font-bold text-[#162231] hover:bg-[#F6F5EF]"
                                @click="toggle({{ $idx }})"
                                :aria-expanded="openIndex === {{ $idx }} ? 'true' : 'false'"
                            >
                                <span>{{ $faq->question }}</span>
                                <span class="font-counter text-lg text-[#1E3A5F] shrink-0" aria-hidden="true" x-text="openIndex === {{ $idx }} ? '-' : '+'"></span>
                            </button>
                            <div x-show="openIndex === {{ $idx }}" x-cloak class="px-5 pb-4 pt-1 text-sm text-[#4C5B6E] leading-relaxed border-t border-[#EAECE4]">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

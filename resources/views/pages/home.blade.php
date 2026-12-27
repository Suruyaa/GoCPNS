@extends('layouts.app')

@section('content')
    @php
        $player = $currentPlayer ?? [];
        $user = auth()->user();
        $xpTotal = (int) ($player['current_xp'] ?? ($user ? $user->xp : 0));
        $levelNow = max(1, (int) ($player['level'] ?? ($user ? $user->level : 1)));
        $rankTitle = $player['rank_title'] ?? ($user ? ($user->rank_title ?: 'Calon Pejuang') : 'Calon Pejuang (Tamu)');
        $streakDays = (int) ($player['current_streak'] ?? ($user ? $user->current_streak : 0));
        $xpInLevel = (int) ($player['xp_in_level'] ?? ($xpTotal % 250));
        $xpNeeded = max(1, (int) ($player['xp_needed'] ?? 250));
        $xpProgressPct = (int) min(100, $player['progress_percent'] ?? round(($xpInLevel / $xpNeeded) * 100));

        $categoryList = $categories ?? collect();
        $featuredTopicList = $featuredTopics ?? collect();
        $featuredTopic = $featuredTopicList->first();
        $recentMaterials = $featuredMaterials ?? collect();
        $archivePreview = $featuredResources ?? collect();
        $statsData = $stats ?? [];
        $questionCount = $statsData['questions'] ?? null;
        $topicCount = $statsData['topics'] ?? null;
        $libraryCount = $statsData['library_resources'] ?? null;
        $materialCount = $statsData['materials'] ?? null;
    @endphp

    {{-- GPU Top Scroll Progress Bar --}}
    <div class="reading-progress-track" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>

    {{-- SECTION 1: Hero Split (Immediate Quick-Play + Live Rank/Streak Card) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-12 sm:pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="nusantara-rule w-32" data-hero-stagger></div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#162231] tracking-tight leading-[1.12]" data-hero-stagger>
                    Latihan Soal &amp; Tryout CAT CPNS yang Terasa Seperti Game, Bukan Tumpukan PDF
                </h1>

                <p class="text-base sm:text-lg text-[#4C5B6E] reading-measure" data-hero-stagger>
                    Kuasai TWK, TIU, TKP, dan SKB lewat misi bertahap dengan pembahasan instan, simulasi Tryout CAT 110 soal berbatas waktu 100 menit, serta arsip dokumen CPNS terindeks siap baca.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1" data-hero-stagger>
                    @if ($featuredTopic && $featuredTopic->category)
                        <form method="POST" action="{{ route('quiz.start', ['category' => $featuredTopic->category->slug, 'topic' => $featuredTopic->slug]) }}">
                            @csrf
                            <x-tactile-button type="submit" variant="crimson" size="lg">
                                Mulai Kuis Cepat Sekarang
                            </x-tactile-button>
                        </form>
                    @else
                        <x-tactile-button :href="route('quest-map')" variant="crimson" size="lg">
                            Mulai Peta Misi CPNS
                        </x-tactile-button>
                    @endif

                    <x-tactile-button :href="route('tryout.lobby')" variant="indigo" size="lg">
                        Simulasi Tryout CAT 110 Soal
                    </x-tactile-button>
                </div>

                <p class="text-xs font-semibold text-[#4C5B6E]">
                    Langsung main tanpa daftar akun. Progres mode tamu bisa diklaim kapan saja ke akunmu.
                </p>

                {{-- Real Database Counts Strip (Only rendered when real counts exist) --}}
                @if ($questionCount || $libraryCount || $materialCount)
                    <dl class="pt-4 border-t border-[#D4DCE6] grid grid-cols-3 gap-4 max-w-lg" data-hero-stagger>
                        @if ($questionCount)
                            <div>
                                <dt class="text-xs font-semibold text-[#4C5B6E]">Bank Soal Terkurasi</dt>
                                <dd class="font-counter text-2xl font-extrabold text-[#1E3A5F]" data-count-up="{{ (int) $questionCount }}" data-count-format="id">{{ number_format((int) $questionCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                        @if ($libraryCount)
                            <div>
                                <dt class="text-xs font-semibold text-[#4C5B6E]">Arsip CPNS Terindeks</dt>
                                <dd class="font-counter text-2xl font-extrabold text-[#1E3A5F]" data-count-up="{{ (int) $libraryCount }}" data-count-format="id">{{ number_format((int) $libraryCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                        @if ($materialCount)
                            <div>
                                <dt class="text-xs font-semibold text-[#4C5B6E]">Rangkuman Materi</dt>
                                <dd class="font-counter text-2xl font-extrabold text-[#1E3A5F]" data-count-up="{{ (int) $materialCount }}" data-count-format="id">{{ number_format((int) $materialCount, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif
            </div>

            {{-- Right Column: Live Tactile Player Status & Daily Mission Preview --}}
            <div class="lg:col-span-5" data-hero-stagger>
                <div class="card-tactile p-6 sm:p-7 space-y-5" data-float data-float-distance="5" data-float-duration="3.6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-[#4C5B6E]">Pangkat ASN Saat Ini</p>
                            <h2 class="text-xl font-extrabold text-[#162231]">{{ $rankTitle }}</h2>
                        </div>
                        <span
                            class="font-counter px-3 py-1.5 rounded-[10px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-sm font-bold shadow-[0_2px_0_#132742]"
                            data-float
                            data-float-distance="3"
                            data-float-duration="3.0"
                            data-float-delay="0.4"
                        >
                            Level <span data-count-up="{{ $levelNow }}">{{ $levelNow }}</span>
                        </span>
                    </div>

                    {{-- XP Bar --}}
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-[#162231]">Progres Menuju Level {{ $levelNow + 1 }}</span>
                            <span class="font-counter text-[#1E3A5F]">
                                <span data-count-up="{{ $xpInLevel }}" data-count-format="id">{{ $xpInLevel }}</span> / {{ $xpNeeded }} XP
                            </span>
                        </div>
                        <div class="xp-track" role="progressbar" aria-valuenow="{{ $xpProgressPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres XP level saat ini">
                            <div class="xp-fill" data-xp-bar="{{ $xpProgressPct }}" style="width: {{ max(4, $xpProgressPct) }}%"></div>
                        </div>
                    </div>

                    {{-- Streak & Passing Grade Target --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-[12px] border-2 border-[#EAECE4] bg-[#F6F5EF] p-3.5">
                            <p class="text-xs font-semibold text-[#4C5B6E]">Streak Harian</p>
                            <p class="font-counter text-2xl font-extrabold text-[#162231] mt-0.5" data-count-up="{{ $streakDays }}" data-count-suffix=" hari">{{ $streakDays }} hari</p>
                        </div>
                        <div class="rounded-[12px] border-2 border-[#EAECE4] bg-[#F6F5EF] p-3.5">
                            <p class="text-xs font-semibold text-[#4C5B6E]">Target SKD Umum</p>
                            <p class="font-counter text-sm font-extrabold text-[#1E3A5F] mt-1.5">65 / 80 / 166</p>
                        </div>
                    </div>

                    {{-- Quick Links Inside Panel --}}
                    <div class="pt-2 border-t border-[#EAECE4] flex items-center justify-between gap-3">
                        <a href="{{ route('passing-grade') }}" class="text-sm font-bold text-[#1E3A5F] hover:underline">
                            Simulasi Passing Grade
                        </a>
                        @auth
                            <a href="{{ route('profile') }}" class="text-sm font-bold text-[#162231] hover:underline">
                                Lihat Lencana
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="text-sm font-bold text-[#C22A2A] hover:underline">
                                Simpan Progres Gratis
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2: 4 Category Pillars (Asymmetric 2x2 Tactile Layout) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 border-t-2 border-[#EAECE4]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-reveal>
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#162231] tracking-tight">
                    Pilih Jalur Belajar SKD dan SKB
                </h2>
                <p class="mt-2 text-sm sm:text-base text-[#4C5B6E]">
                    Setiap kategori disusun menjadi stage topik singkat agar kamu bisa menaklukkan kelemahan satu per satu sebelum menghadapi Tryout penuh.
                </p>
            </div>
            <x-tactile-button :href="route('quest-map')" variant="surface" size="sm">
                Buka Seluruh Peta Misi
            </x-tactile-button>
        </div>

        @if ($categoryList->isEmpty())
            <div class="panel-static p-8 text-center">
                <p class="text-base font-bold text-[#162231]">Kategori latihan sedang disiapkan.</p>
                <p class="mt-1 text-sm text-[#4C5B6E]">Silakan kembali beberapa saat lagi atau buka Arsip CPNS untuk membaca materi.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-reveal-group>
                @foreach ($categoryList as $index => $cat)
                    @php
                        $catRoute = in_array($cat->slug, ['twk', 'tiu', 'tkp', 'skb'], true)
                            ? route('category.' . $cat->slug)
                            : route('category.show', ['category' => $cat->slug]);
                        $isPrimaryCard = $index === 0;
                    @endphp
                    <article class="card-tactile-interactive p-6 flex flex-col justify-between gap-5 {{ $isPrimaryCard ? 'bg-[#FFFFFF] border-[#1E3A5F]' : '' }}">
                        <div class="space-y-3" data-reveal-group>
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-counter px-3 py-1 rounded-[8px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-xs font-extrabold">
                                    {{ $cat->short_name ?? strtoupper($cat->slug) }}
                                </span>

                                @if ($cat->passing_grade)
                                    <span class="font-counter text-xs font-bold px-2.5 py-1 rounded-[8px] bg-[#FDF5DF] border border-[#D99B16] text-[#162231]">
                                        Ambang Batas: {{ $cat->passing_grade }}
                                    </span>
                                @else
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#4C5B6E]">
                                        Seleksi Kompetensi Bidang
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-xl font-extrabold text-[#162231]">
                                <a href="{{ $catRoute }}" class="hover:text-[#1E3A5F]">
                                    {{ $cat->name }}
                                </a>
                            </h3>

                            <p class="text-sm text-[#4C5B6E] leading-relaxed">
                                {{ $cat->description }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-[#EAECE4] flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-4 text-xs font-bold text-[#4C5B6E]">
                                @if (isset($cat->topics_count))
                                    <span class="font-counter">{{ $cat->topics_count }} stage</span>
                                @endif
                                @if (isset($cat->questions_count))
                                    <span class="font-counter">{{ $cat->questions_count }} soal</span>
                                @endif
                                @if ($cat->question_count_tryout > 0)
                                    <span class="font-counter">{{ $cat->question_count_tryout }} soal di CAT</span>
                                @endif
                            </div>

                            <x-tactile-button :href="$catRoute" :variant="$isPrimaryCard ? 'indigo' : 'surface'" size="sm">
                                Pelajari {{ $cat->short_name ?? strtoupper($cat->slug) }}
                            </x-tactile-button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- SECTION 3: Tryout CAT BKN Spotlight (Full-bleed Indigo Tactile Panel) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" data-reveal>
        <div class="card-indigo-panel p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Simulasi Tryout CAT BKN 110 Soal dalam 100 Menit
                </h2>
                <p class="text-sm sm:text-base text-[#E8EFF7] reading-measure">
                    Latih kecepatan membaca, manajemen waktu, dan ketahanan fokus dengan komposisi resmi 30 soal TWK, 35 soal TIU, dan 45 soal TKP. Penilaian dan batas waktu divalidasi langsung di server agar hasil jujur dan akurat.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <x-tactile-button :href="route('tryout.lobby')" variant="crimson" size="lg">
                        Buka Lobi Tryout CAT
                    </x-tactile-button>
                    <x-tactile-button :href="route('passing-grade')" variant="gold" size="lg">
                        Hitung Passing Grade
                    </x-tactile-button>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                <div class="rounded-[14px] bg-[#132742] border-2 border-[#D99B16]/40 p-4 text-center">
                    <p class="text-xs font-bold text-[#E8EFF7]">TWK</p>
                    <p class="font-counter text-3xl font-extrabold text-white mt-1" data-count-up="30">30</p>
                    <p class="font-counter text-xs font-bold text-[#D99B16] mt-1">Min 65</p>
                </div>
                <div class="rounded-[14px] bg-[#132742] border-2 border-[#D99B16]/40 p-4 text-center">
                    <p class="text-xs font-bold text-[#E8EFF7]">TIU</p>
                    <p class="font-counter text-3xl font-extrabold text-white mt-1" data-count-up="35">35</p>
                    <p class="font-counter text-xs font-bold text-[#D99B16] mt-1">Min 80</p>
                </div>
                <div class="rounded-[14px] bg-[#132742] border-2 border-[#D99B16]/40 p-4 text-center">
                    <p class="text-xs font-bold text-[#E8EFF7]">TKP</p>
                    <p class="font-counter text-3xl font-extrabold text-white mt-1" data-count-up="45">45</p>
                    <p class="font-counter text-xs font-bold text-[#D99B16] mt-1">Min 166</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: Library Archive Showcase & Curated Materials (Two-Column Editorial Split) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" data-reveal>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Archive Search Box --}}
            <div class="lg:col-span-5 panel-static p-6 sm:p-7 space-y-5">
                <h2 class="text-2xl font-extrabold text-[#162231]">
                    Perpustakaan Arsip CPNS
                </h2>
                <p class="text-sm text-[#4C5B6E] leading-relaxed">
                    Telusuri modul PDF, slide presentasi, video pembelajaran, lembar kerja, hingga berkas formasi dan regulasi terbaru langsung dari satu kotak pencarian.
                </p>

                <form action="{{ route('library.index') }}" method="GET" class="space-y-3" role="search">
                    <div>
                        <label for="home-library-search" class="sr-only">Cari dokumen atau video CPNS</label>
                        <input
                            id="home-library-search"
                            type="search"
                            name="q"
                            placeholder="Cari contoh: silogisme, UUD 1945, formasi 2026..."
                            class="input-tactile"
                        >
                    </div>
                    <x-tactile-button type="submit" variant="indigo" class="w-full">
                        Cari di Arsip CPNS
                    </x-tactile-button>
                </form>

                <div class="flex flex-wrap gap-2 pt-1">
                    <a href="{{ route('library.index', ['format' => 'pdf']) }}" class="px-3 py-1.5 rounded-[8px] border border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">PDF &amp; Modul</a>
                    <a href="{{ route('library.index', ['format' => 'video']) }}" class="px-3 py-1.5 rounded-[8px] border border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">Video Materi</a>
                    <a href="{{ route('library.index', ['kategori' => 'formasi_2026']) }}" class="px-3 py-1.5 rounded-[8px] border border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">Formasi 2026</a>
                    <a href="{{ route('library.index', ['kategori' => 'skb']) }}" class="px-3 py-1.5 rounded-[8px] border border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">Arsip SKB</a>
                </div>

                @if ($archivePreview->isNotEmpty())
                    <div class="pt-3 border-t border-[#EAECE4] space-y-2">
                        <p class="text-xs font-extrabold text-[#4C5B6E]">Berkas Terbaru di Perpustakaan</p>
                        <ul class="space-y-1.5">
                            @foreach ($archivePreview->take(3) as $res)
                                <li>
                                    <a href="{{ route('library.show', $res) }}" class="text-xs font-bold text-[#162231] hover:text-[#1E3A5F] hover:underline flex items-center justify-between gap-2">
                                        <span class="truncate">{{ $res->title }}</span>
                                        <span class="font-counter shrink-0 px-1.5 py-0.5 rounded bg-[#EAECE4] text-[10px] uppercase">{{ $res->format_type }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Curated Study Articles List --}}
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-2xl font-extrabold text-[#162231]">Rangkuman Materi Pilihan</h2>
                    <a href="{{ route('materials.index') }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                        Semua Materi
                    </a>
                </div>

                @if ($recentMaterials->isEmpty())
                    <div class="panel-static p-6">
                        <p class="text-sm text-[#4C5B6E]">Rangkuman materi akan tampil di sini setelah katalog terisi.</p>
                    </div>
                @else
                    <div class="divide-y-2 divide-[#EAECE4] panel-static overflow-hidden">
                        @foreach ($recentMaterials->take(4) as $mat)
                            @php
                                $matCatSlug = $mat->category?->slug ?? 'twk';
                            @endphp
                            <article class="p-5 hover:bg-[#F6F5EF]/70 transition-colors">
                                <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-[#4C5B6E] mb-1.5">
                                    <span class="px-2 py-0.5 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F]">{{ strtoupper($matCatSlug) }}</span>
                                    <span>{{ $mat->reading_minutes ?? 5 }} menit baca</span>
                                </div>
                                <h3 class="text-base font-extrabold text-[#162231]">
                                    <a href="{{ route('materials.show', ['category' => $matCatSlug, 'material' => $mat->slug]) }}" class="hover:text-[#1E3A5F] hover:underline">
                                        {{ $mat->title }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-[#4C5B6E] line-clamp-2">{{ $mat->excerpt }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- SECTION 5: Real CPNS FAQ Accordion --}}
    @if (!empty($faqs) && count($faqs) > 0)
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="faqAccordion(0)">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#162231] mb-6">
                Pertanyaan yang Sering Ditanyakan Peserta CPNS
            </h2>
            <div class="space-y-3" data-reveal-group>
                @foreach ($faqs as $idx => $faq)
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
@endsection

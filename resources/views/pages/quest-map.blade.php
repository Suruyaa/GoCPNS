@extends('layouts.app')

@section('content')
    @php
        $categoryList = $categories ?? collect();
        $starsByTopic = $completedTopicStars ?? ($topicStars ?? []);
        $totalStages = $categoryList->sum(fn ($c) => $c->topics ? $c->topics->count() : 0);
        $completedStages = count(array_filter($starsByTopic, fn ($s) => (int) $s > 0));
        $progressPct = $totalStages > 0 ? (int) round(($completedStages / $totalStages) * 100) : 0;

        $recommendedCat = null;
        $recommendedTopic = null;
        $fallbackCat = null;
        $fallbackTopic = null;

        foreach ($categoryList as $catItem) {
            foreach (($catItem->topics ?? collect()) as $topicItem) {
                if ($fallbackTopic === null) {
                    $fallbackCat = $catItem;
                    $fallbackTopic = $topicItem;
                }
                if (((int) ($starsByTopic[$topicItem->id] ?? 0)) === 0) {
                    $recommendedCat = $catItem;
                    $recommendedTopic = $topicItem;
                    break 2;
                }
            }
        }

        if ($recommendedTopic === null) {
            $recommendedCat = $fallbackCat;
            $recommendedTopic = $fallbackTopic;
        }
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" x-data="{ activeCategory: {{ \Illuminate\Support\Js::from($activeCategory ?? 'all') }} }">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Peta Misi CPNS'],
        ]" />

        {{-- Header & Overall Progress --}}
        <header class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-8">
            <div class="lg:col-span-7" data-hero-stagger>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                    Peta Misi Latihan CPNS
                </h1>
                <p class="mt-2 text-base text-[#4C5B6E] reading-measure">
                    Selesaikan tiap stage dari TWK, TIU, TKP, hingga SKB untuk mengumpulkan bintang, menjaga streak harian, dan menaikkan Pangkat ASN kamu.
                </p>
            </div>

            <div class="lg:col-span-5 panel-static p-5 space-y-2.5" data-hero-stagger>
                <div class="flex items-center justify-between text-sm font-bold">
                    <span class="text-[#162231]">Progres Penyelesaian Stage</span>
                    <span class="font-counter text-[#1E3A5F]"><span data-count-up="{{ $completedStages }}">{{ $completedStages }}</span> / {{ $totalStages }} Stage</span>
                </div>
                <div class="xp-track" role="progressbar" aria-valuenow="{{ $progressPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase stage selesai">
                    <div class="xp-fill" data-xp-bar="{{ $progressPct }}" style="width: {{ $progressPct }}%"></div>
                </div>
            </div>
        </header>

        {{-- Featured Next Recommended Mission Hero (R-14 Visual Hierarchy Variation) --}}
        @if ($recommendedTopic && $recommendedCat)
            <section aria-label="Misi rekomendasi berikutnya" class="card-indigo-panel p-6 sm:p-8 mb-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center" data-hero-stagger>
                <div class="lg:col-span-8 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#D99B16] text-[#162231] text-xs font-extrabold inline-flex items-center gap-1.5" data-float data-float-distance="4" data-float-duration="3.2">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                            <span>MISI REKOMENDASI BERIKUTNYA</span>
                        </span>
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#132742] border border-white/20 text-[#FDF5DF] text-xs font-bold">
                            {{ $recommendedCat->short_name ?? strtoupper($recommendedCat->slug) }} &middot; STAGE {{ str_pad((string) ($recommendedTopic->stage_number ?? 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        {{ $recommendedTopic->name }}
                    </h2>

                    @if (!empty($recommendedTopic->summary))
                        <p class="text-sm sm:text-base text-[#E8EFF7] reading-measure">
                            {{ $recommendedTopic->summary }}
                        </p>
                    @endif
                </div>

                <div class="lg:col-span-4 flex flex-col gap-3">
                    <form method="POST" action="{{ route('quiz.start', ['category' => $recommendedCat->slug, 'topic' => $recommendedTopic->slug]) }}">
                        @csrf
                        <x-tactile-button type="submit" variant="crimson" size="lg" class="w-full">
                            Mulai Misi Ini Sekarang
                        </x-tactile-button>
                    </form>
                    <x-tactile-button :href="route('quiz.topic', ['category' => $recommendedCat->slug, 'topic' => $recommendedTopic->slug])" variant="gold" class="w-full">
                        Lihat Ringkasan &amp; Materi Stage
                    </x-tactile-button>
                </div>
            </section>
        @endif

        {{-- Category Filter Group --}}
        <div class="flex flex-wrap gap-2 mb-8" role="group" aria-label="Filter kategori misi">
            <button
                type="button"
                @click="activeCategory = 'all'"
                :aria-pressed="activeCategory === 'all' ? 'true' : 'false'"
                class="min-h-[44px] px-4 py-2 rounded-[12px] border-2 text-sm font-bold transition-colors"
                :class="activeCategory === 'all' ? 'bg-[#1E3A5F] border-[#132742] text-white shadow-[0_3px_0_#132742]' : 'bg-white border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]'"
            >
                Semua Jalur
            </button>
            @foreach ($categoryList as $cat)
                <button
                    type="button"
                    @click="activeCategory = '{{ $cat->slug }}'"
                    :aria-pressed="activeCategory === '{{ $cat->slug }}' ? 'true' : 'false'"
                    class="min-h-[44px] px-4 py-2 rounded-[12px] border-2 text-sm font-bold transition-colors"
                    :class="activeCategory === '{{ $cat->slug }}' ? 'bg-[#1E3A5F] border-[#132742] text-white shadow-[0_3px_0_#132742]' : 'bg-white border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]'"
                >
                    {{ $cat->short_name ?? strtoupper($cat->slug) }}
                </button>
            @endforeach
        </div>

        {{-- Mission Paths per Category --}}
        @if ($categoryList->isEmpty())
            <div class="panel-static p-10 text-center space-y-2">
                <p class="text-lg font-extrabold text-[#162231]">Belum ada stage misi yang dipublikasikan.</p>
                <p class="text-sm text-[#4C5B6E]">Coba kembali lagi nanti atau buka Arsip CPNS untuk belajar mandiri.</p>
            </div>
        @else
            <div class="space-y-12">
                @foreach ($categoryList as $cat)
                    @php
                        $catRoute = in_array($cat->slug, ['twk', 'tiu', 'tkp', 'skb'], true)
                            ? route('category.' . $cat->slug)
                            : route('category.show', ['category' => $cat->slug]);
                        $topics = $cat->topics ?? collect();
                    @endphp
                    <section x-show="activeCategory === 'all' || activeCategory === '{{ $cat->slug }}'" class="space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-3 border-b-2 border-[#D4DCE6]">
                            <div class="flex items-center gap-3">
                                <span class="font-counter px-3 py-1.5 rounded-[10px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-sm font-extrabold shadow-[0_3px_0_#132742]">
                                    {{ $cat->short_name ?? strtoupper($cat->slug) }}
                                </span>
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#162231]">{{ $cat->name }}</h2>
                                    @if ($cat->passing_grade)
                                        <p class="text-xs font-bold text-[#4C5B6E]">Ambang batas BKN: {{ $cat->passing_grade }} poin</p>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ $catRoute }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                                Lihat Panduan &amp; Materi {{ $cat->short_name ?? strtoupper($cat->slug) }}
                            </a>
                        </div>

                        @if ($topics->isEmpty())
                            <div class="panel-static p-6 text-sm text-[#4C5B6E]">
                                Belum ada topik pada kategori ini.
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" data-reveal-group>
                                @foreach ($topics as $topic)
                                    @php
                                        $earned = (int) ($starsByTopic[$topic->id] ?? 0);
                                    @endphp
                                    <x-stage-card
                                        :topic="$topic"
                                        :category-slug="$cat->slug"
                                        :category-short-name="$cat->short_name ?? strtoupper($cat->slug)"
                                        :stars="$earned"
                                        :completed="$earned > 0"
                                    />
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection

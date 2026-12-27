@extends('layouts.app')

@section('content')
    @php
        $starsByTopic = $completedTopicStars ?? ($topicStars ?? []);
        $topicList = $topics ?? ($category->topics ?? collect());
        $materialList = $materials ?? ($studyMaterials ?? collect());
        $resourceList = $resources ?? collect();
        $otherCats = $otherCategories ?? collect();
        $faqList = $faqs ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Peta Misi', 'url' => route('quest-map')],
            ['label' => $category->short_name ?? strtoupper($category->slug)],
        ]" />

        {{-- Pillar Hero --}}
        <header class="card-tactile p-6 sm:p-8 mb-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-3" data-hero-stagger>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="font-counter px-3 py-1 rounded-[8px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-xs font-extrabold">
                        {{ $category->short_name ?? strtoupper($category->slug) }}
                    </span>
                    @if ($category->passing_grade)
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#FDF5DF] border border-[#D99B16] text-[#162231] text-xs font-bold">
                            Passing Grade Umum: <span data-count-up="{{ (int) $category->passing_grade }}">{{ $category->passing_grade }}</span>
                        </span>
                    @endif
                    @if ($category->question_count_tryout > 0)
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231] text-xs font-bold">
                            <span data-count-up="{{ (int) $category->question_count_tryout }}">{{ $category->question_count_tryout }}</span> Soal di Tryout CAT
                        </span>
                    @endif
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                    {{ $category->name }}
                </h1>

                <p class="text-base text-[#4C5B6E] reading-measure">
                    {{ $category->description }}
                </p>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-3" data-hero-stagger>
                @if ($topicList->isNotEmpty())
                    <form method="POST" action="{{ route('quiz.start', ['category' => $category->slug, 'topic' => $topicList->first()->slug]) }}">
                        @csrf
                        <x-tactile-button type="submit" variant="crimson" size="lg" class="w-full">
                            Mulai Stage Pertama {{ $category->short_name ?? strtoupper($category->slug) }}
                        </x-tactile-button>
                    </form>
                @endif
                <x-tactile-button :href="route('library.index', ['kategori' => $category->slug])" variant="surface" class="w-full">
                    Buka Arsip Berkas {{ $category->short_name ?? strtoupper($category->slug) }}
                </x-tactile-button>
            </div>
        </header>

        {{-- Stage Grid --}}
        <section class="mb-12">
            <h2 class="text-2xl font-extrabold text-[#162231] mb-5">
                Daftar Stage Latihan {{ $category->short_name ?? strtoupper($category->slug) }}
            </h2>

            @if ($topicList->isEmpty())
                <div class="panel-static p-8 text-center text-sm text-[#4C5B6E]">
                    Stage untuk kategori ini belum tersedia.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" data-reveal-group>
                    @foreach ($topicList as $topic)
                        @php
                            $earned = (int) ($starsByTopic[$topic->id] ?? 0);
                        @endphp
                        <x-stage-card
                            :topic="$topic"
                            :category-slug="$category->slug"
                            :category-short-name="$category->short_name ?? strtoupper($category->slug)"
                            :stars="$earned"
                            :completed="$earned > 0"
                        />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Related Study Materials --}}
        @if ($materialList->isNotEmpty())
            <section class="mb-12">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="text-2xl font-extrabold text-[#162231]">
                        Rangkuman Materi {{ $category->short_name ?? strtoupper($category->slug) }}
                    </h2>
                    <a href="{{ route('materials.index', ['kategori' => $category->slug]) }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                        Lihat Semua
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-reveal-group>
                    @foreach ($materialList as $mat)
                        <article class="card-tactile-interactive p-5 flex flex-col justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-[#4C5B6E] mb-1">{{ $mat->reading_minutes ?? 5 }} menit baca</p>
                                <h3 class="text-lg font-extrabold text-[#162231]">
                                    <a href="{{ route('materials.show', ['category' => $category->slug, 'material' => $mat->slug]) }}" class="hover:text-[#1E3A5F] hover:underline">
                                        {{ $mat->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-[#4C5B6E]">{{ $mat->excerpt }}</p>
                            </div>
                            <a href="{{ route('materials.show', ['category' => $category->slug, 'material' => $mat->slug]) }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                                Baca Rangkuman
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Related Library Archive Files --}}
        @if ($resourceList->isNotEmpty())
            <section class="mb-12">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="text-2xl font-extrabold text-[#162231]">
                        Arsip Berkas {{ $category->short_name ?? strtoupper($category->slug) }}
                    </h2>
                    <a href="{{ route('library.index', ['kategori' => $category->slug]) }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                        Buka Semua Arsip
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" data-reveal-group>
                    @foreach ($resourceList as $res)
                        <article class="card-tactile-interactive p-4 flex flex-col justify-between gap-3">
                            <div>
                                <span class="font-counter text-[11px] font-extrabold px-2 py-0.5 rounded bg-[#EAECE4] text-[#162231] uppercase">
                                    {{ $res->format_type }}
                                </span>
                                <h3 class="mt-2 text-sm font-extrabold text-[#162231] break-words">
                                    <a href="{{ route('library.show', $res) }}" class="hover:text-[#1E3A5F] hover:underline">
                                        {{ $res->title }}
                                    </a>
                                </h3>
                            </div>
                            <p class="font-counter text-xs font-semibold text-[#4C5B6E]">{{ $res->formattedSize() }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Category FAQ --}}
        @if ($faqList->isNotEmpty())
            <section class="max-w-4xl mb-12" x-data="faqAccordion(0)">
                <h2 class="text-2xl font-extrabold text-[#162231] mb-5">
                    Pertanyaan Seputar {{ $category->short_name ?? strtoupper($category->slug) }} CPNS
                </h2>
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

        {{-- Internal Links to Other Pillars --}}
        @if ($otherCats->isNotEmpty())
            <section class="pt-6 border-t-2 border-[#EAECE4]">
                <h2 class="text-lg font-extrabold text-[#162231] mb-4">Jelajahi Kategori CPNS Lainnya</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach ($otherCats as $other)
                        @php
                            $otherUrl = in_array($other->slug, ['twk', 'tiu', 'tkp', 'skb'], true)
                                ? route('category.' . $other->slug)
                                : route('category.show', $other);
                        @endphp
                        <x-tactile-button :href="$otherUrl" variant="surface" size="sm">
                            {{ $other->short_name }}: {{ $other->name }}
                        </x-tactile-button>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

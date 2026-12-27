@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Materi & Rangkuman CPNS'],
        ]" />

        <header class="max-w-3xl space-y-2" data-hero-stagger>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                Rangkuman Materi &amp; Cheat Sheet CPNS
            </h1>
            <p class="text-base text-[#4C5B6E] reading-measure">
                Pelajari inti kisi-kisi TWK, rumus cepat TIU, pola penalaran TKP, dan rangkuman SKB dalam format artikel terstruktur yang langsung terhubung ke latihan soal.
            </p>
        </header>

        {{-- Search & Category Filter --}}
        <section class="panel-static p-5 space-y-4">
            <form method="GET" action="{{ route('materials.index') }}" class="flex flex-col sm:flex-row gap-3" role="search">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <div class="flex-1">
                    <label for="material-search" class="sr-only">Cari rangkuman materi CPNS</label>
                    <input
                        id="material-search"
                        type="search"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari judul materi, contoh: Pancasila, Silogisme, Pelayanan Publik..."
                        class="input-tactile"
                    >
                </div>
                <x-tactile-button type="submit" variant="indigo">Cari Materi</x-tactile-button>
                @if (!empty($search) || !empty($activeCategory))
                    <x-tactile-button :href="route('materials.index')" variant="surface">Reset</x-tactile-button>
                @endif
            </form>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('materials.index', array_filter(['q' => $search ?: null])) }}"
                    class="min-h-[44px] px-4 py-2 rounded-[10px] border-2 text-xs font-extrabold inline-flex items-center {{ $activeCategory === null ? 'bg-[#1E3A5F] border-[#132742] text-white' : 'bg-[#F6F5EF] border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]' }}"
                >
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('materials.index', array_filter(['kategori' => $cat->slug, 'q' => $search ?: null])) }}"
                        class="min-h-[44px] px-4 py-2 rounded-[10px] border-2 text-xs font-extrabold inline-flex items-center gap-1.5 {{ $activeCategory === $cat->slug ? 'bg-[#1E3A5F] border-[#132742] text-white' : 'bg-[#F6F5EF] border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]' }}"
                    >
                        <span>{{ $cat->short_name }}</span>
                        <span class="font-counter opacity-80">({{ (int) ($cat->study_materials_count ?? 0) }})</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Materials Grid --}}
        @if ($materials->isEmpty())
            <div class="panel-static p-10 text-center space-y-3">
                <p class="text-lg font-extrabold text-[#162231]">Materi yang kamu cari belum ditemukan.</p>
                <p class="text-sm text-[#4C5B6E]">Coba kata kunci lain atau jelajahi ribuan berkas PDF dan video di Arsip CPNS.</p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <x-tactile-button :href="route('materials.index')" variant="surface">Tampilkan Semua Materi</x-tactile-button>
                    <x-tactile-button :href="route('library.index', array_filter(['q' => $search ?: null]))" variant="indigo">Cari di Arsip CPNS</x-tactile-button>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" data-reveal-group>
                @foreach ($materials as $mat)
                    @php
                        $catSlug = $mat->category?->slug ?? 'twk';
                    @endphp
                    <article class="card-tactile-interactive p-6 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2 text-xs font-bold">
                                <span class="px-2.5 py-1 rounded-[8px] bg-[#E8EFF7] text-[#1E3A5F]">
                                    {{ $mat->category?->short_name ?? strtoupper($catSlug) }}
                                </span>
                                <span class="text-[#4C5B6E]">{{ $mat->reading_minutes ?? 5 }} menit baca</span>
                            </div>

                            <h2 class="text-lg font-extrabold text-[#162231] leading-snug">
                                <a href="{{ route('materials.show', ['category' => $catSlug, 'material' => $mat->slug]) }}" class="hover:text-[#1E3A5F] hover:underline">
                                    {{ $mat->title }}
                                </a>
                            </h2>

                            <p class="text-sm text-[#4C5B6E] leading-relaxed">
                                {{ $mat->excerpt }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#EAECE4] flex items-center justify-between gap-3">
                            <a href="{{ route('materials.show', ['category' => $catSlug, 'material' => $mat->slug]) }}" class="text-sm font-extrabold text-[#1E3A5F] hover:underline">
                                Baca Artikel
                            </a>
                            @if ($mat->topic)
                                <a href="{{ route('quiz.topic', ['category' => $catSlug, 'topic' => $mat->topic->slug]) }}" class="text-xs font-bold text-[#C22A2A] hover:underline">
                                    Latihan Soal
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($materials->hasPages())
                <nav aria-label="Navigasi halaman materi" class="pt-4">
                    {{ $materials->links() }}
                </nav>
            @endif
        @endif
    </div>
@endsection

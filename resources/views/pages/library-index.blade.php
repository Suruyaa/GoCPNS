@extends('layouts.app')

@section('content')
    @php
        $faqList = $faqs ?? collect();
    @endphp

    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8"
        x-data="{
            isSearching: false,
            viewMode: (function () {
                try {
                    return window.localStorage.getItem('gocpns_library_view') === 'list' ? 'list' : 'grid';
                } catch (e) {
                    return 'grid';
                }
            })(),
            setView(mode) {
                this.viewMode = mode;
                try {
                    window.localStorage.setItem('gocpns_library_view', mode);
                } catch (e) {}
            }
        }"
    >
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Perpustakaan Arsip CPNS'],
        ]" />

        {{-- Header --}}
        <header class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="max-w-3xl space-y-2">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                    Perpustakaan Arsip Belajar CPNS
                </h1>
                <p class="text-base text-[#4C5B6E] reading-measure">
                    Cari, baca langsung di browser, atau unduh koleksi modul PDF, video pembahasan, slide presentasi, dokumen latihan, dan berkas formasi CPNS terindeks.
                </p>
            </div>

            <div class="panel-static px-5 py-3.5 shrink-0">
                <p class="text-xs font-bold text-[#4C5B6E]">Total Berkas Terindeks</p>
                <p class="font-counter text-2xl font-extrabold text-[#1E3A5F]">
                    {{ number_format((int) ($totalResources ?? 0), 0, ',', '.') }} berkas
                </p>
            </div>
        </header>

        {{-- Search & Filter Panel --}}
        <section class="panel-static p-5 sm:p-6 space-y-5">
            <form
                method="GET"
                action="{{ route('library.index') }}"
                @submit="isSearching = true"
                class="grid grid-cols-1 md:grid-cols-12 gap-3"
                role="search"
            >
                <div class="md:col-span-6">
                    <label for="library-q" class="block text-xs font-bold text-[#4C5B6E] mb-1">Kata Kunci Judul atau Isi Berkas</label>
                    <input
                        id="library-q"
                        type="search"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Contoh: TWK Pancasila, Deret Angka, Formasi 2026..."
                        class="input-tactile"
                    >
                </div>

                <div class="md:col-span-3">
                    <label for="library-cat" class="block text-xs font-bold text-[#4C5B6E] mb-1">Kategori</label>
                    <select id="library-cat" name="kategori" class="input-tactile">
                        <option value="">Semua Kategori</option>
                        @foreach ($categoryLabels as $slug => $label)
                            <option value="{{ $slug }}" {{ $activeCategory === $slug ? 'selected' : '' }}>
                                {{ $label }} ({{ number_format((int) ($categoryCounts[$slug] ?? 0), 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="library-format" class="block text-xs font-bold text-[#4C5B6E] mb-1">Format Berkas</label>
                    <select id="library-format" name="format" class="input-tactile">
                        <option value="">Semua Format</option>
                        @foreach ($formatLabels as $fmt => $label)
                            <option value="{{ $fmt }}" {{ $activeFormat === $fmt ? 'selected' : '' }}>
                                {{ $label }} ({{ number_format((int) ($formatCounts[$fmt] ?? 0), 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-12 flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="flex flex-wrap gap-2">
                        @foreach ($formatLabels as $fmt => $label)
                            @if (($formatCounts[$fmt] ?? 0) > 0)
                                <a
                                    href="{{ route('library.index', array_filter(['q' => $search ?: null, 'kategori' => $activeCategory, 'format' => $activeFormat === $fmt ? null : $fmt])) }}"
                                    class="min-h-[44px] px-3.5 py-2 rounded-[10px] border-2 text-xs font-bold inline-flex items-center gap-1.5 {{ $activeFormat === $fmt ? 'bg-[#1E3A5F] border-[#132742] text-white' : 'bg-[#F6F5EF] border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]' }}"
                                >
                                    <span>{{ $label }}</span>
                                    <span class="font-counter opacity-80">{{ number_format((int) $formatCounts[$fmt], 0, ',', '.') }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        @if (!empty($search) || !empty($activeCategory) || !empty($activeFormat))
                            <x-tactile-button :href="route('library.index')" variant="surface" size="sm">
                                Reset Filter
                            </x-tactile-button>
                        @endif
                        <x-tactile-button type="submit" variant="indigo" size="sm">
                            <span x-show="!isSearching">Terapkan Pencarian</span>
                            <span x-show="isSearching" x-cloak>Memuat Arsip...</span>
                        </x-tactile-button>
                    </div>
                </div>
            </form>
        </section>

        {{-- Loading Indicator Overlay Text --}}
        <div x-show="isSearching" x-cloak class="panel-static p-5 text-center text-sm font-bold text-[#1E3A5F]" role="status" aria-live="polite">
            Sedang menyaring arsip CPNS...
        </div>

        {{-- Results Summary & Grid/List View Toggle --}}
        @if ($resources->isEmpty())
            <div class="panel-static p-10 text-center space-y-3">
                <p class="text-lg font-extrabold text-[#162231]">Tidak ada berkas yang cocok dengan filter ini.</p>
                <p class="text-sm text-[#4C5B6E]">Coba ubah kata kunci pencarian atau hapus salah satu filter kategori dan format.</p>
                <div class="pt-2">
                    <x-tactile-button :href="route('library.index')" variant="indigo">
                        Tampilkan Semua Arsip
                    </x-tactile-button>
                </div>
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <p class="text-sm text-[#4C5B6E]">
                        Menampilkan <strong class="font-counter text-[#162231]">{{ $resources->firstItem() }}</strong> sampai
                        <strong class="font-counter text-[#162231]">{{ $resources->lastItem() }}</strong> dari
                        <strong class="font-counter text-[#162231]">{{ number_format($resources->total(), 0, ',', '.') }}</strong> berkas.
                    </p>

                    <div class="inline-flex items-center gap-1 text-xs font-bold text-[#4C5B6E]" role="group" aria-label="Jumlah berkas per halaman">
                        <span>Tampilkan:</span>
                        @foreach ([24, 48, 96] as $optPerPage)
                            <a
                                href="{{ route('library.index', array_filter(['q' => $search ?: null, 'kategori' => $activeCategory, 'format' => $activeFormat, 'per_page' => $optPerPage === 24 ? null : $optPerPage])) }}"
                                class="min-h-[44px] min-w-[44px] px-2.5 rounded-[10px] border-2 font-counter inline-flex items-center justify-center {{ ($perPage ?? 24) === $optPerPage ? 'bg-[#1E3A5F] border-[#132742] text-white' : 'bg-[#FFFFFF] border-[#D4DCE6] text-[#162231] hover:border-[#1E3A5F]' }}"
                                @if (($perPage ?? 24) === $optPerPage) aria-current="true" @endif
                            >
                                {{ $optPerPage }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($resources->hasPages())
                        <div class="inline-flex items-center gap-1.5">
                            @if ($resources->onFirstPage())
                                <span aria-disabled="true" class="min-h-[44px] px-3 rounded-[10px] border-2 border-[#D4DCE6] bg-[#EAECE4] text-[#4C5B6E] opacity-60 text-xs font-extrabold inline-flex items-center cursor-not-allowed">
                                    Prev
                                </span>
                            @else
                                <a href="{{ $resources->previousPageUrl() }}" rel="prev" class="btn-tactile btn-surface btn-sm">
                                    Prev
                                </a>
                            @endif

                            <span class="font-counter text-xs font-extrabold text-[#162231] px-2">
                                Hal {{ $resources->currentPage() }}/{{ $resources->lastPage() }}
                            </span>

                            @if ($resources->hasMorePages())
                                <a href="{{ $resources->nextPageUrl() }}" rel="next" class="btn-tactile btn-indigo btn-sm">
                                    Next
                                </a>
                            @else
                                <span aria-disabled="true" class="min-h-[44px] px-3 rounded-[10px] border-2 border-[#D4DCE6] bg-[#EAECE4] text-[#4C5B6E] opacity-60 text-xs font-extrabold inline-flex items-center cursor-not-allowed">
                                    Next
                                </span>
                            @endif
                        </div>
                    @endif

                    <div class="inline-flex gap-1.5 p-1 rounded-[12px] bg-[#EAECE4] border-2 border-[#D4DCE6]" role="group" aria-label="Mode tampilan arsip">
                        <button
                            type="button"
                            @click="setView('grid')"
                            :aria-pressed="viewMode === 'grid' ? 'true' : 'false'"
                            class="min-h-[44px] px-3.5 py-2 rounded-[9px] text-xs font-extrabold inline-flex items-center gap-1.5"
                            :class="viewMode === 'grid' ? 'bg-[#1E3A5F] text-white' : 'text-[#162231] hover:bg-white/70'"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                            </svg>
                            <span>Kartu</span>
                        </button>
                        <button
                            type="button"
                            @click="setView('list')"
                            :aria-pressed="viewMode === 'list' ? 'true' : 'false'"
                            class="min-h-[44px] px-3.5 py-2 rounded-[9px] text-xs font-extrabold inline-flex items-center gap-1.5"
                            :class="viewMode === 'list' ? 'bg-[#1E3A5F] text-white' : 'text-[#162231] hover:bg-white/70'"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <span>Daftar Ringkas</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Card Grid Mode --}}
            <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($resources as $res)
                    @php
                        $catName = $categoryLabels[$res->category_slug] ?? strtoupper($res->category_slug);
                        $fmtName = $formatLabels[$res->format_type] ?? strtoupper($res->format_type);
                    @endphp
                    <article class="card-tactile-interactive p-5 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-extrabold">
                                <span class="px-2.5 py-1 rounded-[8px] bg-[#E8EFF7] text-[#1E3A5F]">{{ $catName }}</span>
                                <span class="font-counter px-2.5 py-1 rounded-[8px] {{ $res->format_type === 'video' ? 'bg-[#FCECEC] text-[#921D1D]' : 'bg-[#FDF5DF] text-[#162231]' }}">
                                    {{ $fmtName }}
                                </span>
                            </div>

                            <h2 class="text-base font-extrabold text-[#162231] leading-snug break-words">
                                <a href="{{ route('library.show', $res) }}" class="hover:text-[#1E3A5F] hover:underline">
                                    {{ $res->title }}
                                </a>
                            </h2>

                            @if (!empty($res->text_excerpt))
                                <p class="text-xs text-[#4C5B6E] leading-relaxed line-clamp-3">
                                    {{ $res->text_excerpt }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#EAECE4] flex items-center justify-between gap-3 text-xs">
                            <span class="font-counter font-bold text-[#4C5B6E]">
                                {{ $res->formattedSize() }}
                                @if ($res->page_count)
                                    &middot; {{ $res->page_count }} hal
                                @endif
                            </span>

                            <a href="{{ route('library.show', $res) }}" class="font-extrabold text-[#1E3A5F] hover:underline">
                                {{ $res->isInlinePreviewable() ? 'Buka & Baca' : 'Lihat Detail' }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Compact Scannable List Mode --}}
            <div x-show="viewMode === 'list'" x-cloak class="panel-static divide-y-2 divide-[#EAECE4] overflow-hidden">
                @foreach ($resources as $res)
                    @php
                        $catName = $categoryLabels[$res->category_slug] ?? strtoupper($res->category_slug);
                        $fmtName = $formatLabels[$res->format_type] ?? strtoupper($res->format_type);
                    @endphp
                    <article class="p-4 sm:px-5 hover:bg-[#F6F5EF]/70 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-extrabold">
                                <span class="px-2 py-0.5 rounded-[6px] bg-[#E8EFF7] text-[#1E3A5F]">{{ $catName }}</span>
                                <span class="font-counter px-2 py-0.5 rounded-[6px] {{ $res->format_type === 'video' ? 'bg-[#FCECEC] text-[#921D1D]' : 'bg-[#FDF5DF] text-[#162231]' }}">{{ $fmtName }}</span>
                                <span class="font-counter text-[#4C5B6E]">
                                    {{ $res->formattedSize() }}@if ($res->page_count) &middot; {{ $res->page_count }} hal @endif
                                </span>
                            </div>
                            <h2 class="text-sm sm:text-base font-extrabold text-[#162231] break-words">
                                <a href="{{ route('library.show', $res) }}" class="hover:text-[#1E3A5F] hover:underline">
                                    {{ $res->title }}
                                </a>
                            </h2>
                        </div>

                        <div class="shrink-0">
                            <x-tactile-button :href="route('library.show', $res)" variant="surface" size="sm">
                                {{ $res->isInlinePreviewable() ? 'Buka' : 'Detail' }}
                            </x-tactile-button>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($resources->hasPages())
                <div class="pt-4">
                    {{ $resources->onEachSide(1)->links('partials.pagination') }}
                </div>
            @endif
        @endif

        {{-- FAQ --}}
        @if ($faqList->isNotEmpty())
            <section class="max-w-4xl pt-4" x-data="faqAccordion(0)">
                <h2 class="text-2xl font-extrabold text-[#162231] mb-5">Pertanyaan Seputar Arsip Belajar CPNS</h2>
                <div class="space-y-3">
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

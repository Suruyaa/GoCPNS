@extends('layouts.app')

@section('content')
    @php
        $related = $relatedResources ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Arsip CPNS', 'url' => route('library.index')],
            ['label' => $resource->title],
        ]" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Main Viewer Column --}}
            <div class="lg:col-span-8 space-y-6">
                <header class="panel-static p-6 sm:p-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-extrabold">
                        <span class="px-3 py-1 rounded-[8px] border-2 border-[#132742] bg-[#1E3A5F] text-white">
                            {{ $categoryLabel }}
                        </span>
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#FDF5DF] border border-[#D99B16] text-[#162231]">
                            {{ $formatLabel }}
                        </span>
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231]">
                            {{ $resource->formattedSize() }}
                        </span>
                        @if ($resource->page_count)
                            <span class="font-counter px-3 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231]">
                                {{ $resource->page_count }} halaman
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#162231] tracking-tight break-words">
                        {{ $resource->title }}
                    </h1>

                    <p class="text-xs font-medium text-[#4C5B6E] break-all">
                        Berkas sumber: {{ $resource->original_filename }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @if ($fileAvailable ?? true)
                            <x-tactile-button :href="$downloadUrl" variant="crimson">
                                Unduh Berkas Aman
                            </x-tactile-button>
                            @if ($resource->isInlinePreviewable())
                                <x-tactile-button :href="$streamUrl" target="_blank" rel="noopener noreferrer" variant="surface">
                                    Buka di Tab Baru
                                </x-tactile-button>
                            @endif
                        @else
                            <span class="inline-flex items-center px-3.5 py-2 rounded-[10px] border-2 border-[#D4DCE6] bg-[#EAECE4] text-xs font-bold text-[#4C5B6E]">
                                Pratinjau berkas sedang tidak tersedia di server, baca cuplikan teks di bawah.
                            </span>
                        @endif
                    </div>
                </header>

                {{-- Inline Media / Document Previewer --}}
                @if ($fileAvailable ?? true)
                    @if ($resource->format_type === 'pdf')
                        <section class="panel-static overflow-hidden">
                            <div class="px-5 py-3 bg-[#1E3A5F] text-white flex items-center justify-between gap-2 text-xs font-bold">
                                <span>Pembaca PDF Langsung</span>
                                <a href="{{ $streamUrl }}" target="_blank" rel="noopener noreferrer" class="underline text-[#FDF5DF]">Layar Penuh</a>
                            </div>
                            <div class="bg-[#EAECE4]">
                                <iframe
                                    src="{{ $streamUrl }}"
                                    title="Pratinjau PDF {{ $resource->title }}"
                                    width="100%"
                                    height="680"
                                    class="w-full h-[520px] sm:h-[680px] border-0"
                                ></iframe>
                            </div>
                        </section>
                    @elseif ($resource->format_type === 'video')
                        <section class="panel-static overflow-hidden">
                            <div class="px-5 py-3 bg-[#1E3A5F] text-white text-xs font-bold">
                                Pemutar Video Materi CPNS
                            </div>
                            <div class="bg-[#162231] aspect-video">
                                <video
                                    controls
                                    preload="metadata"
                                    width="1280"
                                    height="720"
                                    class="w-full h-full"
                                >
                                    <source src="{{ $streamUrl }}" type="{{ $resource->mime_type ?: 'video/mp4' }}">
                                    Browser kamu belum mendukung pemutaran video HTML5. Silakan gunakan tombol Unduh Berkas Aman di atas.
                                </video>
                            </div>
                        </section>
                    @elseif ($resource->format_type === 'image')
                        <section class="panel-static p-4 bg-white">
                            <img
                                src="{{ $streamUrl }}"
                                alt="Pratinjau gambar {{ $resource->title }}"
                                width="1200"
                                height="900"
                                class="w-full h-auto rounded-[12px] border border-[#EAECE4]"
                            >
                        </section>
                    @endif
                @endif

                {{-- Extracted Text Preview --}}
                @if (!empty($resource->text_excerpt))
                    <section class="panel-static p-6 sm:p-8 space-y-3">
                        <h2 class="text-lg font-extrabold text-[#162231]">Cuplikan Teks Isi Berkas</h2>
                        <div class="reading-measure text-sm text-[#162231] leading-relaxed whitespace-pre-line bg-[#F6F5EF] border border-[#EAECE4] rounded-[12px] p-4">
                            {{ $resource->text_excerpt }}
                        </div>
                    </section>
                @endif
            </div>

            {{-- Sidebar: Related Files & Practice Link --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="card-indigo-panel p-6 space-y-3">
                    <h2 class="text-base font-extrabold text-white">Langsung Uji Pemahamanmu</h2>
                    <p class="text-sm text-[#E8EFF7]">
                        Setelah membaca berkas ini, lanjutkan dengan kuis interaktif atau simulasi Tryout CAT untuk mengukur kecepatan menjawab.
                    </p>
                    <div class="flex flex-col gap-2.5 pt-1">
                        @if (in_array($resource->category_slug, ['twk', 'tiu', 'tkp', 'skb'], true))
                            <x-tactile-button :href="route('category.' . $resource->category_slug)" variant="gold" class="w-full">
                                Latihan Soal {{ strtoupper($resource->category_slug) }}
                            </x-tactile-button>
                        @endif
                        <x-tactile-button :href="route('tryout.lobby')" variant="crimson" class="w-full">
                            Mulai Tryout CAT 110 Soal
                        </x-tactile-button>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <div class="panel-static p-6 space-y-4">
                        <h2 class="text-base font-extrabold text-[#162231]">Arsip {{ $categoryLabel }} Terkait</h2>
                        <ul class="space-y-3 divide-y divide-[#EAECE4]">
                            @foreach ($related as $item)
                                <li class="pt-3 first:pt-0">
                                    <a href="{{ route('library.show', $item) }}" class="block group">
                                        <p class="text-sm font-extrabold text-[#162231] group-hover:text-[#1E3A5F] group-hover:underline break-words">
                                            {{ $item->title }}
                                        </p>
                                        <p class="mt-1 font-counter text-xs font-semibold text-[#4C5B6E]">
                                            {{ strtoupper($item->format_type) }} &middot; {{ $item->formattedSize() }}
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection

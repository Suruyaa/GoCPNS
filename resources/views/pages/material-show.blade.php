@extends('layouts.app')

@section('content')
    @php
        $sections = is_array($material->content_sections) ? $material->content_sections : [];
        $related = $relatedMaterials ?? collect();
    @endphp

    {{-- GPU Top Reading Progress Bar --}}
    <div class="reading-progress-track" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Materi', 'url' => route('materials.index')],
            ['label' => $category->short_name, 'url' => route('category.show', $category)],
            ['label' => $material->title],
        ]" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Main Article Body --}}
            <article class="lg:col-span-8 panel-static p-6 sm:p-10 space-y-8">
                <header class="space-y-4 pb-6 border-b-2 border-[#EAECE4]" data-hero-stagger>
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                        <span class="px-3 py-1 rounded-[8px] border-2 border-[#132742] bg-[#1E3A5F] text-white">
                            {{ $category->short_name }}
                        </span>
                        <span class="px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231]">
                            {{ $material->reading_minutes ?? 5 }} menit baca
                        </span>
                        @if ($material->source_reference)
                            <span class="text-[#4C5B6E]">Sumber: {{ $material->source_reference }}</span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-4xl font-extrabold text-[#162231] tracking-tight leading-tight">
                        {{ $material->title }}
                    </h1>

                    <p class="text-base text-[#4C5B6E] reading-measure">
                        {{ $material->excerpt }}
                    </p>
                </header>

                {{-- Structured Content Sections --}}
                <div class="space-y-8">
                    @foreach ($sections as $sec)
                        <section class="space-y-3">
                            @if (!empty($sec['heading']))
                                <h2 class="text-xl font-extrabold text-[#162231]">{{ $sec['heading'] }}</h2>
                            @endif

                            @if (!empty($sec['body']))
                                <p class="reading-measure text-base text-[#162231] leading-relaxed whitespace-pre-line">
                                    {{ $sec['body'] }}
                                </p>
                            @endif

                            @if (!empty($sec['bullets']) && is_array($sec['bullets']))
                                <ul class="reading-measure space-y-2 pl-5 list-disc text-sm sm:text-base text-[#162231]">
                                    @foreach ($sec['bullets'] as $bullet)
                                        <li class="leading-relaxed">{{ $bullet }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endforeach
                </div>

                {{-- Practice CTA at Bottom of Article --}}
                <div class="pt-6 border-t-2 border-[#EAECE4] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-base font-extrabold text-[#162231]">Sudah paham materinya? Uji langsung lewat soal!</p>
                        <p class="text-sm text-[#4C5B6E]">Kumpulkan XP dan lihat seberapa kuat penguasaanmu di topik ini.</p>
                    </div>

                    @if ($material->topic)
                        <x-tactile-button :href="route('quiz.topic', ['category' => $category->slug, 'topic' => $material->topic->slug])" variant="crimson">
                            Latihan Stage {{ $material->topic->name }}
                        </x-tactile-button>
                    @else
                        <x-tactile-button :href="route('quest-map', ['kategori' => $category->slug])" variant="crimson">
                            Buka Stage {{ $category->short_name }}
                        </x-tactile-button>
                    @endif
                </div>
            </article>

            {{-- Sidebar: Related Materials & Tryout Shortcut --}}
            <aside class="lg:col-span-4 space-y-5" data-reveal>
                @if ($material->topic)
                    <div class="card-indigo-panel p-6 space-y-3">
                        <p class="text-xs font-bold text-[#D99B16] uppercase">Stage Terkait</p>
                        <h2 class="text-lg font-extrabold text-white">{{ $material->topic->name }}</h2>
                        <p class="text-sm text-[#E8EFF7]">Kerjakan kuis interaktif dengan pembahasan instan untuk mengunci pemahaman materi ini.</p>
                        <form method="POST" action="{{ route('quiz.start', ['category' => $category->slug, 'topic' => $material->topic->slug]) }}">
                            @csrf
                            <x-tactile-button type="submit" variant="gold" class="w-full">
                                Mulai Latihan Sekarang
                            </x-tactile-button>
                        </form>
                    </div>
                @endif

                @if ($related->isNotEmpty())
                    <div class="panel-static p-6 space-y-4">
                        <h2 class="text-base font-extrabold text-[#162231]">Materi {{ $category->short_name }} Lainnya</h2>
                        <ul class="space-y-3 divide-y divide-[#EAECE4]">
                            @foreach ($related as $item)
                                <li class="pt-3 first:pt-0">
                                    <a href="{{ route('materials.show', ['category' => $item->category?->slug ?? $category->slug, 'material' => $item->slug]) }}" class="block group">
                                        <p class="text-sm font-extrabold text-[#162231] group-hover:text-[#1E3A5F] group-hover:underline">
                                            {{ $item->title }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#4C5B6E]">{{ $item->reading_minutes ?? 5 }} menit baca</p>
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

@extends('layouts.app')

@section('content')
    @php
        $starsEarned = max(0, min(3, (int) ($bestStars ?? 0)));
        $starsMap = $completedTopicStars ?? [];
        $siblings = $siblingTopics ?? collect();
        $materials = $relatedMaterials ?? collect();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => $category->short_name ?? strtoupper($category->slug), 'url' => route('category.show', $category)],
            ['label' => $topic->name],
        ]" />

        {{-- Stage Hero Card --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-12">
            <div class="lg:col-span-8 card-tactile p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="font-counter px-3 py-1.5 rounded-[8px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-xs font-extrabold shadow-[0_2px_0_#132742]">
                            {{ $category->short_name }} &middot; STAGE {{ str_pad((string) $topic->stage_number, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="font-counter text-xs font-bold px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231]">
                            {{ (int) ($questionCount ?? 0) }} Soal Tersedia
                        </span>
                        @if ($topic->estimated_minutes)
                            <span class="text-xs font-bold text-[#4C5B6E]">~{{ $topic->estimated_minutes }} menit</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-1" aria-label="Rekor bintang terbaik: {{ $starsEarned }} dari 3">
                        @for ($i = 1; $i <= 3; $i++)
                            <svg class="w-5 h-5 {{ $i <= $starsEarned ? 'text-[#D99B16]' : 'text-[#D4DCE6]' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.16c.969 0 1.371 1.24.588 1.81l-3.366 2.445a1 1 0 00-.364 1.118l1.286 3.955c.3.921-.755 1.688-1.54 1.118l-3.366-2.445a1 1 0 00-1.175 0l-3.366 2.445c-.784.57-1.838-.197-1.539-1.118l1.286-3.955a1 1 0 00-.364-1.118L2.065 9.382c-.783-.57-.38-1.81.588-1.81h4.16a1 1 0 00.95-.69l1.286-3.955z" />
                            </svg>
                        @endfor
                    </div>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#162231] tracking-tight">
                    Latihan {{ $topic->name }}
                </h1>

                <p class="text-base text-[#4C5B6E] reading-measure">
                    {{ $topic->summary }}
                </p>

                <div class="rounded-[14px] bg-[#F6F5EF] border-2 border-[#EAECE4] p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div>
                        <p class="font-bold text-[#4C5B6E]">Sistem Poin</p>
                        <p class="mt-0.5 font-extrabold text-[#162231]">
                            {{ $category->slug === 'tkp' ? 'Skala Bobot 1 sampai 5' : 'Benar +5, Salah 0' }}
                        </p>
                    </div>
                    <div>
                        <p class="font-bold text-[#4C5B6E]">Pembahasan</p>
                        <p class="mt-0.5 font-extrabold text-[#162231]">Tampil Instan per Soal</p>
                    </div>
                    <div>
                        <p class="font-bold text-[#4C5B6E]">Hadiah Stage</p>
                        <p class="mt-0.5 font-extrabold text-[#1E3A5F]">XP + Bonus Combo &amp; Bintang</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <form method="POST" action="{{ route('quiz.start', ['category' => $category->slug, 'topic' => $topic->slug]) }}">
                        @csrf
                        <x-tactile-button type="submit" variant="crimson" size="lg" :disabled="(int) ($questionCount ?? 0) === 0">
                            {{ $starsEarned > 0 ? 'Mainkan Ulang Stage Ini' : 'Mulai Latihan Stage Ini' }}
                        </x-tactile-button>
                    </form>

                    <x-tactile-button :href="route('quest-map', ['kategori' => $category->slug])" variant="surface" size="lg">
                        Kembali ke Peta Misi
                    </x-tactile-button>
                </div>
            </div>

            {{-- Related Materials Sidebar --}}
            <aside class="lg:col-span-4 space-y-4">
                <div class="panel-static p-6 space-y-4">
                    <h2 class="text-base font-extrabold text-[#162231]">Baca Materi Sebelum Mulai</h2>
                    @if ($materials->isEmpty())
                        <p class="text-sm text-[#4C5B6E]">Belum ada rangkuman khusus untuk topik ini. Kamu tetap bisa langsung berlatih soal dengan pembahasan lengkap.</p>
                    @else
                        <ul class="space-y-3 divide-y divide-[#EAECE4]">
                            @foreach ($materials as $mat)
                                <li class="pt-3 first:pt-0">
                                    <a
                                        href="{{ route('materials.show', ['category' => $mat->category?->slug ?? $category->slug, 'material' => $mat->slug]) }}"
                                        class="block group"
                                    >
                                        <p class="text-sm font-extrabold text-[#162231] group-hover:text-[#1E3A5F] group-hover:underline">
                                            {{ $mat->title }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#4C5B6E]">{{ $mat->reading_minutes ?? 5 }} menit baca</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </aside>
        </section>

        {{-- Sibling Stages --}}
        @if ($siblings->count() > 1)
            <section>
                <h2 class="text-xl font-extrabold text-[#162231] mb-4">Stage Lainnya di {{ $category->short_name }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($siblings as $sibling)
                        @if ($sibling->id !== $topic->id)
                            @php
                                $sibStars = (int) ($starsMap[$sibling->id] ?? 0);
                            @endphp
                            <x-stage-card
                                :topic="$sibling"
                                :category-slug="$category->slug"
                                :category-short-name="$category->short_name"
                                :stars="$sibStars"
                                :completed="$sibStars > 0"
                            />
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

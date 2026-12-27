@extends('layouts.app')

@section('content')
    @php
        $pg = $passingGrade ?? [
            'passed' => (bool) $attempt->passed_passing_grade,
            'twk' => ['score' => (int) $attempt->score_twk, 'passing_grade' => 65, 'max' => 150, 'passed' => $attempt->score_twk >= 65],
            'tiu' => ['score' => (int) $attempt->score_tiu, 'passing_grade' => 80, 'max' => 175, 'passed' => $attempt->score_tiu >= 80],
            'tkp' => ['score' => (int) $attempt->score_tkp, 'passing_grade' => 166, 'max' => 225, 'passed' => $attempt->score_tkp >= 166],
            'total' => (int) $attempt->score_total,
            'max_total' => 550,
        ];
        $passed = (bool) ($pg['passed'] ?? false);
        $subtests = [
            ['key' => 'twk', 'label' => 'TWK (Wawasan Kebangsaan)', 'data' => $pg['twk']],
            ['key' => 'tiu', 'label' => 'TIU (Intelegensia Umum)', 'data' => $pg['tiu']],
            ['key' => 'tkp', 'label' => 'TKP (Karakteristik Pribadi)', 'data' => $pg['tkp']],
        ];
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8" x-data="{ reviewFilter: 'all' }">
        {{-- Official Passing Grade BKN Verdict --}}
        <section class="rounded-[22px] border-2 p-6 sm:p-10 {{ $passed ? 'bg-[#E8F7EE] border-[#15803D] shadow-[0_5px_0_#0F5E2C]' : 'bg-[#FCECEC] border-[#C22A2A] shadow-[0_5px_0_#921D1D]' }}">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="inline-flex px-3.5 py-1 rounded-[8px] text-xs font-extrabold tracking-wide {{ $passed ? 'bg-[#15803D] text-white' : 'bg-[#C22A2A] text-white' }}">
                        {{ $passed ? 'LULUS PASSING GRADE BKN (JALUR UMUM)' : 'BELUM MEMENUHI PASSING GRADE BKN' }}
                    </span>

                    <h1 class="text-2xl sm:text-4xl font-extrabold text-[#162231]">
                        Laporan Evaluasi Tryout CAT SKD
                    </h1>

                    <p class="text-sm sm:text-base text-[#162231] reading-measure">
                        @if ($passed)
                            Selamat! Ketiga subtes TWK, TIU, dan TKP milikmu telah melampaui ambang batas resmi BKN (65 / 80 / 166). Pertahankan konsistensi dan tingkatkan total skor untuk posisi perankingan SKB.
                        @else
                            Salah satu atau lebih subtes masih berada di bawah ambang batas resmi BKN (TWK 65, TIU 80, TKP 166). Fokus perbaiki subtes yang masih merah lewat Peta Misi di bawah.
                        @endif
                    </p>
                </div>

                <div class="lg:col-span-4 rounded-[16px] bg-white border-2 border-[#D4DCE6] p-5 text-center space-y-1">
                    <p class="text-xs font-bold text-[#4C5B6E]">Total Skor SKD</p>
                    <p class="font-counter text-5xl font-extrabold text-[#1E3A5F]" data-count-up="{{ (int) $pg['total'] }}">
                        {{ (int) $pg['total'] }}
                    </p>
                    <p class="font-counter text-xs font-bold text-[#4C5B6E]">dari maksimal {{ (int) $pg['max_total'] }}</p>
                    <p class="pt-2 font-counter text-sm font-extrabold text-[#7C5300]">
                        <span data-count-up="{{ (int) $attempt->xp_earned }}" data-count-prefix="+" data-count-suffix=" XP">+{{ (int) $attempt->xp_earned }} XP</span> Diperoleh
                    </p>
                </div>
            </div>
        </section>

        {{-- Per-Category Score Breakdown --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($subtests as $sub)
                @php
                    $d = $sub['data'];
                    $subPassed = (bool) $d['passed'];
                    $pct = $d['max'] > 0 ? min(100, (int) round(($d['score'] / $d['max']) * 100)) : 0;
                    $pgPct = $d['max'] > 0 ? min(100, (int) round(($d['passing_grade'] / $d['max']) * 100)) : 0;
                @endphp
                <article class="panel-static p-5 space-y-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-extrabold text-[#162231]">{{ $sub['label'] }}</h2>
                            <p class="font-counter text-xs font-bold text-[#4C5B6E]">Ambang batas: {{ $d['passing_grade'] }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-[8px] text-xs font-extrabold {{ $subPassed ? 'bg-[#E8F7EE] text-[#0F5E2C]' : 'bg-[#FCECEC] text-[#921D1D]' }}">
                            {{ $subPassed ? 'Lulus' : 'Kurang ' . ($d['passing_grade'] - $d['score']) }}
                        </span>
                    </div>

                    <div class="flex items-baseline gap-1.5">
                        <span class="font-counter text-4xl font-extrabold text-[#162231]" data-count-up="{{ (int) $d['score'] }}">{{ $d['score'] }}</span>
                        <span class="font-counter text-sm font-bold text-[#4C5B6E]">/ {{ $d['max'] }}</span>
                    </div>

                    <div class="relative h-3 rounded-full bg-[#EAECE4] border border-[#D4DCE6] overflow-hidden">
                        <div class="h-full rounded-full {{ $subPassed ? 'bg-[#15803D]' : 'bg-[#C22A2A]' }}" data-xp-bar="{{ $pct }}" style="width: {{ $pct }}%"></div>
                        <div class="absolute top-0 bottom-0 w-0.5 bg-[#162231]" style="left: {{ $pgPct }}%" title="Garis Passing Grade"></div>
                    </div>

                    <a href="{{ route('category.' . $sub['key']) }}" class="inline-block text-xs font-extrabold text-[#1E3A5F] hover:underline">
                        Latih Stage {{ strtoupper($sub['key']) }}
                    </a>
                </article>
            @endforeach
        </section>

        {{-- Action Row --}}
        <div class="flex flex-wrap items-center gap-3">
            <form method="POST" action="{{ route('tryout.start') }}">
                @csrf
                <x-tactile-button type="submit" variant="crimson" size="lg">
                    Kerjakan Paket Tryout Baru
                </x-tactile-button>
            </form>
            <x-tactile-button :href="route('quest-map')" variant="indigo" size="lg">
                Perbaiki Subtes di Peta Misi
            </x-tactile-button>
            <x-tactile-button :href="route('leaderboard')" variant="surface" size="lg">
                Lihat Papan Peringkat
            </x-tactile-button>
        </div>

        {{-- Filterable Answer Review --}}
        <section class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-2xl font-extrabold text-[#162231]">Pembahasan Lembar Jawaban ({{ count($reviewItems) }} Soal)</h2>
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter pembahasan soal">
                    <button type="button" @click="reviewFilter = 'all'" :aria-pressed="reviewFilter === 'all' ? 'true' : 'false'" class="px-3.5 py-2 min-h-[44px] rounded-[10px] text-xs font-bold border-2" :class="reviewFilter === 'all' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-white text-[#162231] border-[#D4DCE6]'">Semua</button>
                    <button type="button" @click="reviewFilter = 'twk'" :aria-pressed="reviewFilter === 'twk' ? 'true' : 'false'" class="px-3.5 py-2 min-h-[44px] rounded-[10px] text-xs font-bold border-2" :class="reviewFilter === 'twk' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-white text-[#162231] border-[#D4DCE6]'">TWK</button>
                    <button type="button" @click="reviewFilter = 'tiu'" :aria-pressed="reviewFilter === 'tiu' ? 'true' : 'false'" class="px-3.5 py-2 min-h-[44px] rounded-[10px] text-xs font-bold border-2" :class="reviewFilter === 'tiu' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-white text-[#162231] border-[#D4DCE6]'">TIU</button>
                    <button type="button" @click="reviewFilter = 'tkp'" :aria-pressed="reviewFilter === 'tkp' ? 'true' : 'false'" class="px-3.5 py-2 min-h-[44px] rounded-[10px] text-xs font-bold border-2" :class="reviewFilter === 'tkp' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-white text-[#162231] border-[#D4DCE6]'">TKP</button>
                    <button type="button" @click="reviewFilter = 'wrong'" :aria-pressed="reviewFilter === 'wrong' ? 'true' : 'false'" class="px-3.5 py-2 min-h-[44px] rounded-[10px] text-xs font-bold border-2" :class="reviewFilter === 'wrong' ? 'bg-[#C22A2A] text-white border-[#921D1D]' : 'bg-white text-[#162231] border-[#D4DCE6]'">Perlu Evaluasi</button>
                </div>
            </div>

            <div class="space-y-4">
                @foreach ($reviewItems as $item)
                    @php
                        $q = $item['question'];
                        $catSlug = $item['category_slug'] ?: 'twk';
                        $needsWork = $item['is_tkp'] ? ($item['points_awarded'] < 4) : !$item['is_correct'];
                    @endphp
                    <article
                        x-show="reviewFilter === 'all' || reviewFilter === '{{ $catSlug }}' || (reviewFilter === 'wrong' && {{ $needsWork ? 'true' : 'false' }})"
                        class="panel-static p-5 sm:p-6 space-y-4"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-counter px-2.5 py-1 rounded-[8px] bg-[#1E3A5F] text-white text-xs font-extrabold">
                                    #{{ $item['number'] }}
                                </span>
                                <span class="px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231] text-xs font-extrabold uppercase">
                                    {{ $item['category_short'] ?: strtoupper($catSlug) }}
                                </span>
                            </div>

                            <span class="font-counter px-2.5 py-1 rounded-[8px] text-xs font-extrabold {{ !$needsWork ? 'bg-[#E8F7EE] text-[#0F5E2C]' : 'bg-[#FCECEC] text-[#921D1D]' }}">
                                @if ($item['is_tkp'])
                                    Skor TKP: +{{ $item['points_awarded'] }}
                                @else
                                    {{ $item['is_correct'] ? 'Benar (+5)' : ($item['selected_option'] ? 'Salah (0)' : 'Tidak Dijawab (0)') }}
                                @endif
                            </span>
                        </div>

                        <p class="reading-measure text-base font-semibold text-[#162231] leading-relaxed whitespace-pre-line">
                            {{ $q->stem }}
                        </p>

                        <div class="flex flex-wrap gap-3 text-xs font-bold">
                            <span class="px-3 py-1.5 rounded-[8px] bg-[#F6F5EF] border border-[#D4DCE6] text-[#162231]">
                                Pilihanmu: <strong class="font-counter">{{ $item['selected_option'] ?? 'Kosong' }}</strong>
                            </span>
                            <span class="px-3 py-1.5 rounded-[8px] bg-[#E8F7EE] border border-[#15803D] text-[#0F5E2C]">
                                {{ $item['is_tkp'] ? 'Opsi Poin 5' : 'Kunci Jawaban' }}: <strong class="font-counter">{{ $item['correct_option'] ?? '-' }}</strong>
                            </span>
                        </div>

                        @if (!empty($item['explanation']))
                            <div class="rounded-[12px] bg-[#F6F5EF] border border-[#D4DCE6] p-4">
                                <p class="text-xs font-extrabold text-[#1E3A5F] mb-1">Pembahasan</p>
                                <p class="reading-measure text-sm text-[#162231] leading-relaxed whitespace-pre-line">{{ $item['explanation'] }}</p>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection

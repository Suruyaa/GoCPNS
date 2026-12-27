@extends('layouts.app')

@section('content')
    @php
        $stars = max(0, min(3, (int) ($attempt->stars ?? 0)));
        $accuracy = (int) ($summary['accuracy_percent'] ?? ($attempt->total_questions > 0 ? round(($attempt->correct_count / $attempt->total_questions) * 100) : 0));
        $topicName = $topic?->name ?? 'Stage Latihan';
        $catSlug = $category?->slug ?? 'twk';
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        {{-- Result Summary Hero --}}
        <section class="card-tactile p-6 sm:p-10 text-center space-y-6">
            <div class="flex items-center justify-center gap-3" aria-label="Perolehan {{ $stars }} dari 3 bintang">
                @for ($i = 1; $i <= 3; $i++)
                    <div
                        data-gsap-star="{{ $i <= $stars ? 'earned' : 'empty' }}"
                        class="w-14 h-14 sm:w-16 sm:h-16 rounded-[16px] border-2 flex items-center justify-center {{ $i <= $stars ? 'bg-[#FDF5DF] border-[#D99B16] text-[#D99B16] shadow-[0_4px_0_#A67308]' : 'bg-[#EAECE4] border-[#D4DCE6] text-[#B6C4D4]' }}"
                    >
                        <svg class="w-8 h-8" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.16c.969 0 1.371 1.24.588 1.81l-3.366 2.445a1 1 0 00-.364 1.118l1.286 3.955c.3.921-.755 1.688-1.54 1.118l-3.366-2.445a1 1 0 00-1.175 0l-3.366 2.445c-.784.57-1.838-.197-1.539-1.118l1.286-3.955a1 1 0 00-.364-1.118L2.065 9.382c-.783-.57-.38-1.81.588-1.81h4.16a1 1 0 00.95-.69l1.286-3.955z" />
                        </svg>
                    </div>
                @endfor
            </div>

            <div class="space-y-2">
                <p class="text-xs font-extrabold text-[#1E3A5F] uppercase tracking-wide">
                    {{ $category?->short_name ?? 'LATIHAN' }} SELESAI
                </p>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#162231]">
                    {{ $topicName }}
                </h1>
                <p class="text-sm sm:text-base text-[#4C5B6E]">
                    @if ($stars === 3)
                        Penguasaan sangat solid! Kamu siap melanjutkan ke stage berikutnya.
                    @elseif ($stars === 2)
                        Hasil yang baik. Ulas beberapa soal di bawah agar akurasimu makin tajam.
                    @else
                        Langkah awal yang bagus. Pelajari pembahasan soal di bawah lalu coba ulangi stage ini.
                    @endif
                </p>
            </div>

            {{-- Metric Tiles --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                <div class="rounded-[14px] border-2 border-[#D4DCE6] bg-[#F6F5EF] p-4">
                    <p class="text-xs font-bold text-[#4C5B6E]">Total Skor</p>
                    <p class="font-counter text-2xl sm:text-3xl font-extrabold text-[#1E3A5F] mt-1" data-count-up="{{ (int) $attempt->score_total }}">
                        {{ (int) $attempt->score_total }}
                    </p>
                </div>
                <div class="rounded-[14px] border-2 border-[#D99B16] bg-[#FDF5DF] p-4">
                    <p class="text-xs font-bold text-[#4C5B6E]">XP Diperoleh</p>
                    <p class="font-counter text-2xl sm:text-3xl font-extrabold text-[#162231] mt-1" data-count-up="{{ (int) $attempt->xp_earned }}" data-count-prefix="+" data-count-suffix=" XP">
                        +{{ (int) $attempt->xp_earned }} XP
                    </p>
                </div>
                <div class="rounded-[14px] border-2 border-[#D4DCE6] bg-[#F6F5EF] p-4">
                    <p class="text-xs font-bold text-[#4C5B6E]">Jawaban Tepat</p>
                    <p class="font-counter text-2xl sm:text-3xl font-extrabold text-[#15803D] mt-1">
                        {{ (int) $attempt->correct_count }}/{{ (int) $attempt->total_questions }}
                    </p>
                </div>
                <div class="rounded-[14px] border-2 border-[#D4DCE6] bg-[#F6F5EF] p-4">
                    <p class="text-xs font-bold text-[#4C5B6E]">Combo Tertinggi</p>
                    <p class="font-counter text-2xl sm:text-3xl font-extrabold text-[#162231] mt-1">
                        {{ (int) $attempt->max_combo }}x
                    </p>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center justify-center gap-3 pt-3">
                @if ($nextTopic && $category)
                    <x-tactile-button :href="route('quiz.topic', ['category' => $category->slug, 'topic' => $nextTopic->slug])" variant="crimson" size="lg">
                        Lanjut Stage: {{ $nextTopic->name }}
                    </x-tactile-button>
                @endif

                @if ($topic && $category)
                    <form method="POST" action="{{ route('quiz.start', ['category' => $category->slug, 'topic' => $topic->slug]) }}">
                        @csrf
                        <x-tactile-button type="submit" variant="indigo" size="lg">
                            Ulangi Stage Ini
                        </x-tactile-button>
                    </form>
                @endif

                <x-tactile-button :href="route('quest-map', ['kategori' => $catSlug])" variant="surface" size="lg">
                    Kembali ke Peta Misi
                </x-tactile-button>
            </div>

            @guest
                <div class="mt-4 rounded-[12px] border-2 border-[#1E3A5F] bg-[#E8EFF7] p-4 text-sm text-[#162231] flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                    <span>Kamu baru saja meraih <strong>+{{ (int) $attempt->xp_earned }} XP</strong> di mode tamu. Masuk atau buat akun gratis agar XP ini tersimpan permanen.</span>
                    <a href="{{ route('register') }}" class="btn-tactile btn-indigo btn-sm shrink-0">Simpan ke Akun</a>
                </div>
            @endguest
        </section>

        {{-- Full Answer Review --}}
        <section class="space-y-4">
            <h2 class="text-2xl font-extrabold text-[#162231]">Pembahasan Lengkap Soal</h2>

            @foreach ($reviewItems as $item)
                @php
                    $q = $item['question'];
                    $good = $item['is_correct'] || ($item['is_tkp'] && $item['points_awarded'] >= 4);
                @endphp
                <article class="panel-static p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#1E3A5F] text-white text-xs font-extrabold">
                            SOAL #{{ $item['number'] }}
                        </span>
                        <span class="font-counter px-3 py-1 rounded-[8px] text-xs font-extrabold {{ $good ? 'bg-[#E8F7EE] text-[#0F5E2C]' : 'bg-[#FCECEC] text-[#921D1D]' }}">
                            @if ($item['is_tkp'])
                                Bobot TKP: +{{ $item['points_awarded'] }} poin
                            @else
                                {{ $item['is_correct'] ? 'Benar (+5 poin)' : 'Belum Tepat (0 poin)' }}
                            @endif
                        </span>
                    </div>

                    <p class="reading-measure text-base font-semibold text-[#162231] leading-relaxed whitespace-pre-line">
                        {{ $q->stem }}
                    </p>

                    <div class="grid grid-cols-1 gap-2">
                        @foreach (($q->options ?? []) as $opt)
                            @php
                                $key = strtoupper((string) ($opt['key'] ?? ''));
                                $isSelected = $item['selected_option'] === $key;
                                $isBest = $item['correct_option'] === $key;
                                $rowClass = 'bg-[#F6F5EF] border-[#EAECE4]';
                                if ($isBest) {
                                    $rowClass = 'bg-[#E8F7EE] border-[#15803D]';
                                } elseif ($isSelected && !$good) {
                                    $rowClass = 'bg-[#FCECEC] border-[#C22A2A]';
                                } elseif ($isSelected) {
                                    $rowClass = 'bg-[#E8EFF7] border-[#1E3A5F]';
                                }
                            @endphp
                            <div class="rounded-[10px] border-2 px-3.5 py-2.5 flex items-start justify-between gap-3 text-sm {{ $rowClass }}">
                                <div class="flex items-start gap-2.5">
                                    <span class="font-counter font-extrabold text-[#162231]">{{ $key }}.</span>
                                    <span class="text-[#162231]">{{ $opt['text'] ?? '' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0 text-xs font-bold">
                                    @if ($item['is_tkp'] && isset($item['tkp_scores'][$key]))
                                        <span class="font-counter px-2 py-0.5 rounded bg-white border border-[#D4DCE6]">Skor {{ $item['tkp_scores'][$key] }}</span>
                                    @endif
                                    @if ($isSelected)
                                        <span class="px-2 py-0.5 rounded bg-[#1E3A5F] text-white">Pilihanmu</span>
                                    @endif
                                    @if ($isBest)
                                        <span class="px-2 py-0.5 rounded bg-[#15803D] text-white">{{ $item['is_tkp'] ? 'Poin 5' : 'Kunci' }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (!empty($item['explanation']))
                        <div class="rounded-[12px] bg-[#F6F5EF] border border-[#D4DCE6] p-4">
                            <p class="text-xs font-extrabold text-[#1E3A5F] mb-1">Pembahasan</p>
                            <p class="reading-measure text-sm text-[#162231] leading-relaxed whitespace-pre-line">{{ $item['explanation'] }}</p>
                        </div>
                    @endif
                </article>
            @endforeach
        </section>
    </div>
@endsection

@extends('layouts.arena')

@php
    $tryoutPayload = [
        'attemptUuid' => $attempt->uuid,
        'answerUrl' => route('api.attempts.answer', ['attempt' => $attempt->uuid]),
        'flagUrl' => route('api.attempts.flag', ['attempt' => $attempt->uuid]),
        'finishUrl' => route('api.attempts.finish', ['attempt' => $attempt->uuid]),
        'resultUrl' => route('tryout.result', ['attempt' => $attempt->uuid]),
        'questions' => $questionsPayload ?? [],
        'existingAnswers' => $existingAnswers ?? [],
        'existingFlags' => $existingFlags ?? [],
        'remainingSeconds' => (int) ($remainingSeconds ?? 6000),
    ];
@endphp

@section('arena-header-title')
    <p class="text-[11px] font-bold text-[#1E3A5F] truncate">SIMULASI CAT BKN</p>
    <h1 class="text-sm sm:text-base font-extrabold text-[#162231] truncate">Tryout SKD 110 Soal</h1>
@endsection

@section('arena-header-actions')
    <a href="{{ route('tryout.lobby') }}" class="btn-tactile btn-surface btn-sm">Lobi</a>
@endsection

@section('content')
    <div
        x-data="tryoutEngine({{ \Illuminate\Support\Js::from($tryoutPayload) }})"
        class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6"
    >
        {{-- Mobile Compact Sticky Status Bar (< lg) --}}
        <div class="lg:hidden sticky top-16 z-30 -mx-3 px-3 py-2.5 mb-4 bg-[#F6F5EF]/95 border-b-2 border-[#D4DCE6] flex items-center justify-between gap-2">
            <div class="font-counter px-3 py-1.5 rounded-[10px] border-2 text-sm font-extrabold" :class="timerUrgencyClass" aria-live="off">
                <span x-text="formattedTimer"></span>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="openNavDrawer()"
                    class="btn-tactile btn-surface btn-sm"
                    aria-label="Buka peta nomor soal"
                >
                    <span class="font-counter" x-text="answeredCount + '/' + questions.length"></span>
                    <span>Peta</span>
                </button>
                <button
                    type="button"
                    @click="openFinishModal()"
                    class="btn-tactile btn-crimson btn-sm"
                >
                    Selesai
                </button>
            </div>
        </div>

        {{-- Network Error Banner --}}
        <div
            x-show="errorMessage"
            x-cloak
            role="alert"
            class="mb-4 rounded-[14px] border-2 border-[#C22A2A] bg-[#FCECEC] px-4 py-3 text-sm font-semibold text-[#921D1D]"
            x-text="errorMessage"
        ></div>

        {{-- Desktop 2-Column Split Layout: 68% Question Panel Left, 32% Sticky Number Grid + Timer Right --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- LEFT: Question Panel (8 of 12 cols ~ 67%) --}}
            <section class="lg:col-span-8 space-y-4">
                <template x-if="currentQuestion">
                    <div x-ref="questionPanel" class="card-tactile p-5 sm:p-8 space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EAECE4]">
                            <div class="flex items-center gap-2">
                                <span class="font-counter px-3 py-1 rounded-[8px] bg-[#1E3A5F] text-white text-xs font-extrabold" x-text="'NO. ' + (currentIndex + 1) + ' / ' + questions.length"></span>
                                <span class="px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231] text-xs font-extrabold uppercase" x-text="currentQuestion.category_slug"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span x-show="saving" x-cloak class="text-xs font-bold text-[#4C5B6E]">Menyimpan...</span>
                                <button
                                    type="button"
                                    @click="toggleFlag()"
                                    class="min-h-[44px] px-3.5 py-2 rounded-[10px] border-2 text-xs font-extrabold transition-colors"
                                    :class="isCurrentFlagged ? 'bg-[#D99B16] border-[#A67308] text-[#162231]' : 'bg-white border-[#D4DCE6] text-[#162231] hover:border-[#D99B16]'"
                                    :aria-pressed="isCurrentFlagged ? 'true' : 'false'"
                                >
                                    <span x-text="isCurrentFlagged ? 'Ditandai Ragu-Ragu' : 'Tandai Ragu-Ragu (R)'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="reading-measure text-base sm:text-lg font-semibold text-[#162231] leading-relaxed whitespace-pre-line" x-text="currentQuestion.stem"></div>

                        {{-- Options A-E --}}
                        <div class="space-y-3" role="radiogroup" aria-label="Pilihan jawaban Tryout CAT">
                            <template x-for="opt in currentQuestion.options" :key="opt.key">
                                <button
                                    type="button"
                                    role="radio"
                                    :aria-checked="currentSelection === opt.key ? 'true' : 'false'"
                                    @click="selectOption(opt.key)"
                                    class="option-card"
                                    :class="currentSelection === opt.key ? 'is-selected' : ''"
                                >
                                    <span class="keycap-badge" x-text="opt.key"></span>
                                    <span class="flex-1 text-sm sm:text-base font-medium leading-relaxed" x-text="opt.text"></span>
                                </button>
                            </template>
                        </div>

                        {{-- Bottom Prev/Next Controls --}}
                        <div class="pt-4 border-t border-[#EAECE4] flex flex-wrap items-center justify-between gap-3">
                            <button
                                type="button"
                                @click="prevQuestion()"
                                :disabled="currentIndex === 0"
                                class="btn-tactile btn-surface"
                            >
                                Soal Sebelumnya
                            </button>

                            <div class="flex items-center gap-2.5">
                                <template x-if="currentIndex < questions.length - 1">
                                    <button
                                        type="button"
                                        @click="nextQuestion()"
                                        class="btn-tactile btn-indigo"
                                    >
                                        Simpan &amp; Lanjut
                                    </button>
                                </template>
                                <template x-if="currentIndex === questions.length - 1">
                                    <button
                                        type="button"
                                        @click="openFinishModal()"
                                        class="btn-tactile btn-crimson"
                                    >
                                        Selesai Ujian
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </section>

            {{-- RIGHT: Sticky Desktop Control Rail (4 of 12 cols ~ 33%) --}}
            <aside class="hidden lg:block lg:col-span-4 sticky top-20 space-y-4">
                {{-- Countdown Timer & Sound Toggle --}}
                <div class="panel-static p-5 space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-[#4C5B6E]">Sisa Waktu Server</p>
                            <p
                                class="font-counter text-3xl font-extrabold mt-0.5 px-3 py-1 rounded-[10px] border-2 inline-block"
                                :class="timerUrgencyClass"
                                x-text="formattedTimer"
                            ></p>
                        </div>

                        <button
                            type="button"
                            @click="toggleSound()"
                            class="w-11 h-11 rounded-[10px] border-2 border-[#D4DCE6] bg-white flex items-center justify-center text-[#162231] hover:border-[#1E3A5F]"
                            :aria-label="muted ? 'Aktifkan suara peringatan' : 'Matikan suara peringatan'"
                        >
                            <svg x-show="!muted" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5zM15.54 8.46a5 5 0 010 7.07" />
                            </svg>
                            <svg x-show="muted" x-cloak class="w-5 h-5 text-[#4C5B6E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5zM23 9l-6 6M17 9l6 6" />
                            </svg>
                        </button>
                    </div>

                    {{-- Subtest Progress Summary --}}
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-[#EAECE4]">
                        <template x-for="(bucket, key) in categoryStats" :key="key">
                            <div class="rounded-[10px] bg-[#F6F5EF] border border-[#EAECE4] p-2.5 text-center">
                                <p class="text-[11px] font-extrabold text-[#4C5B6E]" x-text="bucket.label"></p>
                                <p class="font-counter text-sm font-extrabold text-[#162231]" x-text="bucket.answered + '/' + bucket.total"></p>
                                <p class="font-counter text-[10px] font-bold text-[#1E3A5F]" x-text="'PG ' + bucket.min"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center justify-between text-xs font-bold text-[#4C5B6E]">
                        <span>Dijawab: <strong class="font-counter text-[#15803D]" x-text="answeredCount"></strong></span>
                        <span>Ragu: <strong class="font-counter text-[#7C5300]" x-text="flaggedCount"></strong></span>
                        <span>Kosong: <strong class="font-counter text-[#162231]" x-text="unansweredCount"></strong></span>
                    </div>
                </div>

                {{-- 1-110 Number Grid --}}
                <div class="panel-static p-5 space-y-3">
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter peta nomor soal">
                        <button type="button" @click="activeFilter = 'all'" :aria-pressed="activeFilter === 'all' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'all' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Semua</button>
                        <button type="button" @click="activeFilter = 'twk'" :aria-pressed="activeFilter === 'twk' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'twk' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TWK</button>
                        <button type="button" @click="activeFilter = 'tiu'" :aria-pressed="activeFilter === 'tiu' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'tiu' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TIU</button>
                        <button type="button" @click="activeFilter = 'tkp'" :aria-pressed="activeFilter === 'tkp' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'tkp' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TKP</button>
                        <button type="button" @click="activeFilter = 'flagged'" :aria-pressed="activeFilter === 'flagged' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'flagged' ? 'bg-[#D99B16] text-[#162231] border-[#A67308]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Ragu</button>
                        <button type="button" @click="activeFilter = 'unanswered'" :aria-pressed="activeFilter === 'unanswered' ? 'true' : 'false'" class="min-h-[44px] px-3 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'unanswered' ? 'bg-[#C22A2A] text-white border-[#921D1D]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Kosong</button>
                    </div>

                    <div class="grid grid-cols-5 gap-2 max-h-[300px] overflow-y-auto pr-1">
                        <template x-for="item in filteredIndexes" :key="item.q.id">
                            <button
                                type="button"
                                @click="jumpTo(item.idx)"
                                class="cat-cell"
                                :class="cellClass(item.q.id, item.idx)"
                                :aria-label="'Lompat ke soal nomor ' + (item.idx + 1)"
                                x-text="item.idx + 1"
                            ></button>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="openFinishModal()"
                        class="btn-tactile btn-crimson w-full mt-2"
                    >
                        Selesai &amp; Kumpulkan Jawaban
                    </button>
                </div>
            </aside>
        </div>

        {{-- MOBILE BOTTOM-SHEET MODAL: Question Number Grid --}}
        <div
            x-show="showNavDrawer"
            x-cloak
            class="modal-backdrop lg:hidden"
            role="dialog"
            aria-modal="true"
            aria-labelledby="mobile-grid-title"
            @click.self="closeNavDrawer()"
        >
            <div x-ref="navDrawerPanel" class="modal-panel p-5 space-y-4">
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#EAECE4]">
                    <div>
                        <h2 id="mobile-grid-title" class="text-base font-extrabold text-[#162231]">Peta Nomor Soal</h2>
                        <p class="text-xs font-semibold text-[#4C5B6E]">
                            Dijawab <span class="font-counter text-[#15803D]" x-text="answeredCount"></span> &middot;
                            Ragu <span class="font-counter text-[#7C5300]" x-text="flaggedCount"></span> &middot;
                            Kosong <span class="font-counter text-[#162231]" x-text="unansweredCount"></span>
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="closeNavDrawer()"
                        class="w-11 h-11 rounded-[10px] border-2 border-[#D4DCE6] bg-[#F6F5EF] font-extrabold text-[#162231]"
                        aria-label="Tutup peta nomor soal"
                    >
                        &times;
                    </button>
                </div>

                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter peta nomor soal seluler">
                    <button type="button" @click="activeFilter = 'all'" :aria-pressed="activeFilter === 'all' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'all' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Semua</button>
                    <button type="button" @click="activeFilter = 'twk'" :aria-pressed="activeFilter === 'twk' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'twk' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TWK</button>
                    <button type="button" @click="activeFilter = 'tiu'" :aria-pressed="activeFilter === 'tiu' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'tiu' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TIU</button>
                    <button type="button" @click="activeFilter = 'tkp'" :aria-pressed="activeFilter === 'tkp' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'tkp' ? 'bg-[#1E3A5F] text-white border-[#132742]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">TKP</button>
                    <button type="button" @click="activeFilter = 'flagged'" :aria-pressed="activeFilter === 'flagged' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'flagged' ? 'bg-[#D99B16] text-[#162231] border-[#A67308]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Ragu</button>
                    <button type="button" @click="activeFilter = 'unanswered'" :aria-pressed="activeFilter === 'unanswered' ? 'true' : 'false'" class="min-h-[44px] px-3.5 py-2 rounded-[10px] text-xs font-bold border-2" :class="activeFilter === 'unanswered' ? 'bg-[#C22A2A] text-white border-[#921D1D]' : 'bg-[#F6F5EF] text-[#162231] border-[#D4DCE6]'">Kosong</button>
                </div>

                <div class="grid grid-cols-5 sm:grid-cols-8 gap-2 max-h-[48vh] overflow-y-auto py-1">
                    <template x-for="item in filteredIndexes" :key="item.q.id">
                        <button
                            type="button"
                            @click="jumpTo(item.idx)"
                            class="cat-cell"
                            :class="cellClass(item.q.id, item.idx)"
                            x-text="item.idx + 1"
                        ></button>
                    </template>
                </div>
            </div>
        </div>

        {{-- CONFIRM FINISH MODAL --}}
        <div
            x-show="showFinishModal"
            x-cloak
            class="modal-backdrop"
            role="dialog"
            aria-modal="true"
            aria-labelledby="finish-modal-title"
            @click.self="closeFinishModal()"
        >
            <div x-ref="finishModalPanel" class="modal-panel p-6 sm:p-7 space-y-5">
                <div class="space-y-2">
                    <h2 id="finish-modal-title" class="text-xl font-extrabold text-[#162231]">
                        Kumpulkan Lembar Jawaban Tryout?
                    </h2>
                    <p class="text-sm text-[#4C5B6E]">
                        Setelah dikumpulkan, jawaban terkunci dan server akan menghitung skor TWK, TIU, TKP, serta status kelulusan Passing Grade BKN.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-[12px] border-2 border-[#15803D] bg-[#E8F7EE] p-3">
                        <p class="text-xs font-bold text-[#0F5E2C]">Terjawab</p>
                        <p class="font-counter text-2xl font-extrabold text-[#162231]" x-text="answeredCount"></p>
                    </div>
                    <div class="rounded-[12px] border-2 border-[#D99B16] bg-[#FDF5DF] p-3">
                        <p class="text-xs font-bold text-[#7C5300]">Ragu-Ragu</p>
                        <p class="font-counter text-2xl font-extrabold text-[#162231]" x-text="flaggedCount"></p>
                    </div>
                    <div class="rounded-[12px] border-2 border-[#D4DCE6] bg-[#F6F5EF] p-3">
                        <p class="text-xs font-bold text-[#4C5B6E]">Kosong</p>
                        <p class="font-counter text-2xl font-extrabold text-[#162231]" x-text="unansweredCount"></p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                    <button
                        type="button"
                        @click="closeFinishModal()"
                        :disabled="finishing"
                        class="btn-tactile btn-surface"
                    >
                        Kembali Mengerjakan
                    </button>
                    <button
                        type="button"
                        @click="confirmFinish(false)"
                        :disabled="finishing"
                        class="btn-tactile btn-crimson"
                    >
                        <span x-show="!finishing">Ya, Selesaikan Tryout</span>
                        <span x-show="finishing" x-cloak>Menilai Jawaban...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.arena')

@php
    $topicModel = $topic ?? $attempt->topic;
    $categoryModel = $category ?? $topicModel?->category;
    $quizPayload = [
        'attemptUuid' => $attempt->uuid,
        'answerUrl' => route('api.attempts.answer', ['attempt' => $attempt->uuid]),
        'finishUrl' => route('api.attempts.finish', ['attempt' => $attempt->uuid]),
        'resultUrl' => route('quiz.result', ['attempt' => $attempt->uuid]),
        'questions' => $questionsPayload ?? $questions ?? [],
        'existingAnswers' => $existingAnswers ?? [],
        'initialCombo' => (int) ($initialCombo ?? $attempt->current_combo ?? 0),
        'initialXp' => (int) ($initialXp ?? $attempt->xp_earned ?? 0),
    ];
@endphp

@section('arena-header-title')
    <p class="text-xs font-bold text-[#1E3A5F] truncate">
        {{ $categoryModel?->short_name ?? 'LATIHAN STAGE' }}
    </p>
    <h1 class="text-sm sm:text-base font-extrabold text-[#162231] truncate">
        {{ $topicModel?->name ?? 'Arena Latihan GoCPNS' }}
    </h1>
@endsection

@section('arena-header-actions')
    <a href="{{ route('quest-map') }}" class="btn-tactile btn-surface btn-sm">
        Keluar
    </a>
@endsection

@section('content')
    <div
        x-data="quizEngine({{ \Illuminate\Support\Js::from($quizPayload) }})"
        class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-5"
    >
        {{-- Top Game HUD Strip --}}
        <div class="panel-static p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex-1 min-w-[180px] space-y-1.5">
                <div class="flex items-center justify-between text-xs font-bold">
                    <span class="text-[#4C5B6E]">Progres Soal</span>
                    <span class="font-counter text-[#162231]" x-text="answeredCount + ' / ' + questions.length"></span>
                </div>
                <div class="xp-track">
                    <div class="xp-fill" :style="'width: ' + progressPercent + '%'"></div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span
                    x-ref="comboBadge"
                    class="hud-pill"
                    :class="combo >= 3 ? 'bg-[#FDF5DF] border-[#D99B16]' : 'bg-[#EAECE4] border-[#D4DCE6]'"
                    aria-live="polite"
                >
                    <span class="text-xs text-[#4C5B6E]">Combo</span>
                    <span class="font-counter font-extrabold text-[#162231]" x-text="combo + 'x'"></span>
                </span>

                <span class="hud-pill bg-[#E8EFF7] border-[#1E3A5F]">
                    <span x-ref="xpCounter" class="font-counter font-extrabold text-[#1E3A5F]" x-text="sessionXp + ' XP'"></span>
                </span>

                <button
                    type="button"
                    @click="toggleSound()"
                    class="w-11 h-11 rounded-[10px] border-2 border-[#D4DCE6] bg-white flex items-center justify-center text-[#162231] hover:border-[#1E3A5F]"
                    :aria-label="muted ? 'Aktifkan efek suara' : 'Matikan efek suara'"
                    :aria-pressed="muted ? 'true' : 'false'"
                >
                    <svg x-show="!muted" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5zM15.54 8.46a5 5 0 010 7.07M19.07 4.93a10 10 0 010 14.14" />
                    </svg>
                    <svg x-show="muted" x-cloak class="w-5 h-5 text-[#4C5B6E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5zM23 9l-6 6M17 9l6 6" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Error Alert --}}
        <div
            x-show="errorMessage"
            x-cloak
            role="alert"
            class="rounded-[14px] border-2 border-[#C22A2A] bg-[#FCECEC] px-4 py-3 text-sm font-semibold text-[#921D1D]"
            x-text="errorMessage"
        ></div>

        {{-- Empty State --}}
        <template x-if="questions.length === 0">
            <div class="panel-static p-8 text-center space-y-3">
                <p class="text-lg font-extrabold text-[#162231]">Soal untuk sesi ini belum tersedia.</p>
                <a href="{{ route('quest-map') }}" class="btn-tactile btn-indigo">Kembali ke Peta Misi</a>
            </div>
        </template>

        {{-- Active Question Card --}}
        <template x-if="currentQuestion">
            <div x-ref="questionCard" class="space-y-5">
                <article class="card-tactile p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-counter px-3 py-1 rounded-[8px] bg-[#1E3A5F] text-white text-xs font-extrabold" x-text="'SOAL ' + (currentIndex + 1) + ' DARI ' + questions.length"></span>
                        <div class="flex items-center gap-2 text-xs font-bold">
                            <span class="px-2.5 py-1 rounded-[8px] bg-[#EAECE4] text-[#162231] uppercase" x-text="currentQuestion.category_slug || 'SKD'"></span>
                            <span class="px-2.5 py-1 rounded-[8px] bg-[#FDF5DF] text-[#162231] capitalize" x-text="currentQuestion.difficulty || 'sedang'"></span>
                        </div>
                    </div>

                    <div class="reading-measure text-base sm:text-lg font-semibold text-[#162231] leading-relaxed whitespace-pre-line" x-text="currentQuestion.stem"></div>

                    {{-- Answer Options (A-E) --}}
                    <div class="space-y-3" role="group" aria-label="Pilihan jawaban">
                        <template x-for="opt in currentQuestion.options" :key="opt.key">
                            <button
                                type="button"
                                :data-option-key="opt.key"
                                @click="submitOption(opt.key)"
                                :disabled="isCurrentAnswered || submitting"
                                class="option-card"
                                :class="optionStateClass(opt.key)"
                            >
                                <span class="keycap-badge" x-text="opt.key"></span>
                                <span class="flex-1 text-sm sm:text-base font-medium leading-relaxed" x-text="opt.text"></span>
                                <template x-if="tkpOptionScore(opt.key) !== null">
                                    <span class="font-counter shrink-0 px-2.5 py-1 rounded-[8px] bg-[#FFFFFF] border border-[#D4DCE6] text-xs font-extrabold text-[#162231]" x-text="'Bobot ' + tkpOptionScore(opt.key)"></span>
                                </template>
                            </button>
                        </template>
                    </div>

                    <p class="hidden lg:block text-xs text-[#4C5B6E]">
                        Pintasan keyboard: tekan tombol <kbd class="font-counter px-1.5 py-0.5 rounded bg-[#EAECE4] border border-[#D4DCE6]">A</kbd> sampai <kbd class="font-counter px-1.5 py-0.5 rounded bg-[#EAECE4] border border-[#D4DCE6]">E</kbd> untuk menjawab, lalu <kbd class="font-counter px-1.5 py-0.5 rounded bg-[#EAECE4] border border-[#D4DCE6]">Enter</kbd> atau panah kanan untuk lanjut.
                    </p>
                </article>

                {{-- Instant Server-Verified Feedback --}}
                <div
                    x-show="isCurrentAnswered"
                    x-cloak
                    aria-live="polite"
                    class="rounded-[18px] border-2 p-6 space-y-3"
                    :class="isCurrentPositive ? 'bg-[#E8F7EE] border-[#15803D] shadow-[0_4px_0_#0F5E2C]' : 'bg-[#FCECEC] border-[#C22A2A] shadow-[0_4px_0_#921D1D]'"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p
                            class="text-base font-extrabold"
                            :class="isCurrentPositive ? 'text-[#0F5E2C]' : 'text-[#921D1D]'"
                            x-text="feedbackHeadline"
                        ></p>
                        <span class="font-counter text-xs font-bold px-2.5 py-1 rounded-[8px] bg-white border border-[#D4DCE6] text-[#162231]" x-text="selectedOptionLabel"></span>
                    </div>

                    <div class="reading-measure text-sm text-[#162231] leading-relaxed whitespace-pre-line" x-text="feedbackDetail"></div>
                </div>

                {{-- Navigation Footer --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <button
                        type="button"
                        @click="prevQuestion()"
                        :disabled="currentIndex === 0"
                        class="btn-tactile btn-surface"
                    >
                        Sebelumnya
                    </button>

                    <div class="flex items-center gap-3">
                        <template x-if="!isLastQuestion">
                            <button
                                type="button"
                                @click="nextQuestion()"
                                :disabled="!isCurrentAnswered"
                                class="btn-tactile btn-indigo"
                            >
                                Soal Berikutnya
                            </button>
                        </template>

                        <template x-if="isLastQuestion || allAnswered">
                            <button
                                type="button"
                                @click="finishQuiz()"
                                :disabled="finishing || !allAnswered"
                                class="btn-tactile btn-emerald"
                            >
                                <span x-show="!finishing">Selesai &amp; Lihat Hasil</span>
                                <span x-show="finishing" x-cloak>Menghitung Skor...</span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endsection

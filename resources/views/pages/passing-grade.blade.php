@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <x-breadcrumb :items="$breadcrumbs ?? [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Passing Grade CPNS'],
        ]" />

        {{-- Header --}}
        <header class="max-w-3xl mb-8" data-hero-stagger>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#162231] tracking-tight leading-tight">
                Kalkulator &amp; Panduan Passing Grade SKD CPNS Resmi BKN
            </h1>
            <p class="mt-3 text-base text-[#4C5B6E] reading-measure">
                Simulasikan skor TWK, TIU, dan TKP milikmu sesuai ketentuan Nilai Ambang Batas SKD BKN. Geser pengatur skor atau masukkan angka langsung untuk mengecek status kelulusan per jalur formasi.
            </p>
        </header>

        {{-- Interactive Passing Grade Calculator --}}
        <section
            x-data="passingGradeCalculator()"
            aria-label="Kalkulator simulasi Passing Grade SKD"
            class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mb-12"
        >
            {{-- Controls Panel --}}
            <div class="lg:col-span-7 card-tactile p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#162231]">Atur Skor Simulasi</h2>
                        <p class="text-xs text-[#4C5B6E]">Skor maksimal SKD adalah 550 (TWK 150, TIU 175, TKP 225).</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="applyPreset('batas_aman')" class="px-3.5 py-2 min-h-[44px] rounded-[10px] border-2 border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">
                            Batas Aman
                        </button>
                        <button type="button" @click="applyPreset('kompetitif')" class="px-3.5 py-2 min-h-[44px] rounded-[10px] border-2 border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">
                            Skor Kompetitif
                        </button>
                        <button type="button" @click="applyPreset('gagal_satu')" class="px-3.5 py-2 min-h-[44px] rounded-[10px] border-2 border-[#D4DCE6] bg-[#F6F5EF] text-xs font-bold text-[#162231] hover:border-[#1E3A5F]">
                            Contoh Gagal 1 Subtes
                        </button>
                    </div>
                </div>

                {{-- Pathway Selector --}}
                <div>
                    <label for="calc-pathway" class="block text-sm font-bold text-[#162231] mb-1.5">
                        Jalur Formasi CPNS
                    </label>
                    <select id="calc-pathway" x-model="pathwayKey" class="input-tactile font-semibold">
                        <template x-for="(item, key) in pathways" :key="key">
                            <option :value="key" x-text="item.label"></option>
                        </template>
                    </select>
                    <p class="mt-1.5 text-xs text-[#4C5B6E]" x-text="pathway.note"></p>
                </div>

                {{-- TWK Slider --}}
                <div class="p-4 rounded-[14px] border-2 border-[#EAECE4] bg-[#F6F5EF]/60 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <label for="calc-twk" class="text-sm font-extrabold text-[#162231]">
                            TWK (30 soal, benar +5)
                        </label>
                        <div class="flex items-center gap-2">
                            <input
                                id="calc-twk-num"
                                type="number"
                                min="0"
                                max="150"
                                step="5"
                                x-model.number="twk"
                                aria-label="Nilai TWK"
                                class="font-counter w-20 text-center py-1 px-2 rounded-[8px] border-2 border-[#D4DCE6] bg-white font-bold text-sm text-[#162231]"
                            >
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">/ 150</span>
                        </div>
                    </div>
                    <input id="calc-twk" type="range" min="0" max="150" step="5" x-model.number="twk" class="tactile-range">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-[#4C5B6E]" x-text="pathway.twk !== null ? 'Ambang batas: ' + pathway.twk : 'Tidak ada batas khusus TWK'"></span>
                        <span :class="twkPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="deltaLabel(clampedTwk, pathway.twk)"></span>
                    </div>
                </div>

                {{-- TIU Slider --}}
                <div class="p-4 rounded-[14px] border-2 border-[#EAECE4] bg-[#F6F5EF]/60 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <label for="calc-tiu" class="text-sm font-extrabold text-[#162231]">
                            TIU (35 soal, benar +5)
                        </label>
                        <div class="flex items-center gap-2">
                            <input
                                id="calc-tiu-num"
                                type="number"
                                min="0"
                                max="175"
                                step="5"
                                x-model.number="tiu"
                                aria-label="Nilai TIU"
                                class="font-counter w-20 text-center py-1 px-2 rounded-[8px] border-2 border-[#D4DCE6] bg-white font-bold text-sm text-[#162231]"
                            >
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">/ 175</span>
                        </div>
                    </div>
                    <input id="calc-tiu" type="range" min="0" max="175" step="5" x-model.number="tiu" class="tactile-range">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-[#4C5B6E]" x-text="'Ambang batas: ' + pathway.tiu"></span>
                        <span :class="tiuPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="deltaLabel(clampedTiu, pathway.tiu)"></span>
                    </div>
                </div>

                {{-- TKP Slider --}}
                <div class="p-4 rounded-[14px] border-2 border-[#EAECE4] bg-[#F6F5EF]/60 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <label for="calc-tkp" class="text-sm font-extrabold text-[#162231]">
                            TKP (45 soal, bobot 1 sampai 5)
                        </label>
                        <div class="flex items-center gap-2">
                            <input
                                id="calc-tkp-num"
                                type="number"
                                min="0"
                                max="225"
                                step="1"
                                x-model.number="tkp"
                                aria-label="Nilai TKP"
                                class="font-counter w-20 text-center py-1 px-2 rounded-[8px] border-2 border-[#D4DCE6] bg-white font-bold text-sm text-[#162231]"
                            >
                            <span class="font-counter text-xs font-bold text-[#4C5B6E]">/ 225</span>
                        </div>
                    </div>
                    <input id="calc-tkp" type="range" min="0" max="225" step="1" x-model.number="tkp" class="tactile-range">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-[#4C5B6E]" x-text="pathway.tkp !== null ? 'Ambang batas: ' + pathway.tkp : 'Tidak ada batas khusus TKP'"></span>
                        <span :class="tkpPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="deltaLabel(clampedTkp, pathway.tkp)"></span>
                    </div>
                </div>
            </div>

            {{-- Verdict Panel --}}
            <div class="lg:col-span-5 space-y-5">
                <div
                    class="rounded-[18px] border-2 p-6 sm:p-7 space-y-5 transition-colors"
                    :class="isPassed ? 'bg-[#E8F7EE] border-[#15803D] shadow-[0_5px_0_#0F5E2C]' : 'bg-[#FCECEC] border-[#C22A2A] shadow-[0_5px_0_#921D1D]'"
                    aria-live="polite"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="px-3 py-1 rounded-[8px] text-xs font-extrabold tracking-wide"
                            :class="isPassed ? 'bg-[#15803D] text-white' : 'bg-[#C22A2A] text-white'"
                            x-text="statusTitle"
                        ></span>
                        <span class="text-xs font-bold text-[#4C5B6E]" x-text="pathway.label"></span>
                    </div>

                    <div class="flex items-baseline gap-2">
                        <span class="font-counter text-5xl font-extrabold text-[#162231]" x-text="totalScore"></span>
                        <span class="font-counter text-lg font-bold text-[#4C5B6E]">/ 550</span>
                    </div>

                    <p class="text-sm font-medium text-[#162231] leading-relaxed" x-text="statusSummary"></p>

                    <div class="grid grid-cols-3 gap-2.5 pt-2">
                        <div class="rounded-[12px] border-2 bg-white p-3 text-center" :class="twkPassed ? 'border-[#15803D]' : 'border-[#C22A2A]'">
                            <p class="text-xs font-bold text-[#4C5B6E]">TWK</p>
                            <p class="font-counter text-xl font-extrabold text-[#162231]" x-text="clampedTwk"></p>
                            <p class="text-[11px] font-bold" :class="twkPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="twkPassed ? 'Lulus' : 'Kurang'"></p>
                        </div>
                        <div class="rounded-[12px] border-2 bg-white p-3 text-center" :class="tiuPassed ? 'border-[#15803D]' : 'border-[#C22A2A]'">
                            <p class="text-xs font-bold text-[#4C5B6E]">TIU</p>
                            <p class="font-counter text-xl font-extrabold text-[#162231]" x-text="clampedTiu"></p>
                            <p class="text-[11px] font-bold" :class="tiuPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="tiuPassed ? 'Lulus' : 'Kurang'"></p>
                        </div>
                        <div class="rounded-[12px] border-2 bg-white p-3 text-center" :class="tkpPassed ? 'border-[#15803D]' : 'border-[#C22A2A]'">
                            <p class="text-xs font-bold text-[#4C5B6E]">TKP</p>
                            <p class="font-counter text-xl font-extrabold text-[#162231]" x-text="clampedTkp"></p>
                            <p class="text-[11px] font-bold" :class="tkpPassed ? 'text-[#0F5E2C]' : 'text-[#921D1D]'" x-text="tkpPassed ? 'Lulus' : 'Kurang'"></p>
                        </div>
                    </div>
                </div>

                <div class="card-indigo-panel p-6 space-y-3">
                    <h2 class="text-base font-extrabold text-white">Uji Skor Aslimu Sekarang</h2>
                    <p class="text-sm text-[#E8EFF7]">
                        Kerjakan simulasi Tryout CAT 110 soal dalam 100 menit untuk melihat apakah skormu benar-benar menembus ambang batas BKN.
                    </p>
                    <x-tactile-button :href="route('tryout.lobby')" variant="gold" class="w-full">
                        Masuk Lobi Tryout CAT
                    </x-tactile-button>
                </div>
            </div>
        </section>

        {{-- Official Reference Table --}}
        <section class="panel-static p-6 sm:p-8 mb-12" data-reveal>
            <h2 class="text-xl font-extrabold text-[#162231] mb-4">
                Tabel Nilai Ambang Batas (Passing Grade) SKD CPNS
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b-2 border-[#D4DCE6] bg-[#F6F5EF] text-[#162231]">
                            <th class="py-3 px-4 font-extrabold">Jalur Formasi</th>
                            <th class="py-3 px-4 font-extrabold">TWK Min</th>
                            <th class="py-3 px-4 font-extrabold">TIU Min</th>
                            <th class="py-3 px-4 font-extrabold">TKP Min</th>
                            <th class="py-3 px-4 font-extrabold">Total SKD Min</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECE4]">
                        <tr>
                            <td class="py-3 px-4 font-bold text-[#162231]">Formasi Umum</td>
                            <td class="py-3 px-4 font-counter font-bold">65</td>
                            <td class="py-3 px-4 font-counter font-bold">80</td>
                            <td class="py-3 px-4 font-counter font-bold">166</td>
                            <td class="py-3 px-4 font-counter font-bold">311 (wajib lulus tiap subtes)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-[#162231]">Lulusan Terbaik (Cumlaude)</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">85</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">311</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-[#162231]">Diaspora</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">85</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">311</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-[#162231]">Penyandang Disabilitas</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">60</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">286</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-bold text-[#162231]">Putra/Putri Papua</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">60</td>
                            <td class="py-3 px-4 text-[#4C5B6E]">Tidak ditetapkan</td>
                            <td class="py-3 px-4 font-counter font-bold">286</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- FAQ Section --}}
        @if (!empty($faqs) && count($faqs) > 0)
            <section class="max-w-4xl" x-data="faqAccordion(0)">
                <h2 class="text-2xl font-extrabold text-[#162231] mb-5">Pertanyaan Umum Passing Grade CPNS</h2>
                <div class="space-y-3" data-reveal-group>
                    @foreach ($faqs as $idx => $faq)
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

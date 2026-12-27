@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
        {{-- Ringkasan halaman --}}
        <p class="text-xs sm:text-sm font-medium text-[#4C5B6E]">
            Halaman <strong class="font-counter text-[#162231]">{{ number_format($paginator->currentPage(), 0, ',', '.') }}</strong>
            dari <strong class="font-counter text-[#162231]">{{ number_format($paginator->lastPage(), 0, ',', '.') }}</strong>
            <span class="hidden sm:inline">
                ({{ number_format($paginator->firstItem() ?? 0, 0, ',', '.') }}-{{ number_format($paginator->lastItem() ?? 0, 0, ',', '.') }}
                dari {{ number_format($paginator->total(), 0, ',', '.') }} data)
            </span>
        </p>

        {{-- Kontrol halaman --}}
        <div class="flex flex-wrap items-center justify-center gap-2">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Halaman sebelumnya"
                    class="min-h-[44px] px-3.5 py-2 rounded-[12px] border-2 border-[#D4DCE6] bg-[#EAECE4] text-[#4C5B6E] opacity-60 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 cursor-not-allowed select-none"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Halaman sebelumnya"
                    class="btn-tactile btn-surface btn-sm inline-flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                    <span>Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor halaman (tampil rapi di tablet/desktop) --}}
            <div class="hidden sm:flex items-center gap-1.5">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="min-h-[44px] min-w-[36px] px-2 inline-flex items-center justify-center text-sm font-bold text-[#4C5B6E] select-none">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page === $paginator->currentPage())
                                <span
                                    aria-current="page"
                                    class="min-h-[44px] min-w-[44px] px-3 py-2 rounded-[12px] border-2 border-[#132742] bg-[#1E3A5F] text-white font-counter text-sm font-extrabold inline-flex items-center justify-center"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="Buka halaman {{ $page }}"
                                    class="min-h-[44px] min-w-[44px] px-3 py-2 rounded-[12px] border-2 border-[#D4DCE6] bg-[#FFFFFF] text-[#162231] hover:border-[#1E3A5F] hover:text-[#1E3A5F] font-counter text-sm font-bold inline-flex items-center justify-center transition-colors"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Tombol Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Halaman berikutnya"
                    class="btn-tactile btn-indigo btn-sm inline-flex items-center gap-1.5"
                >
                    <span>Berikutnya</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Halaman berikutnya"
                    class="min-h-[44px] px-3.5 py-2 rounded-[12px] border-2 border-[#D4DCE6] bg-[#EAECE4] text-[#4C5B6E] opacity-60 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 cursor-not-allowed select-none"
                >
                    <span>Berikutnya</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif

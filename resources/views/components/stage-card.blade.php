@props([
    'topic',
    'categorySlug',
    'categoryShortName' => null,
    'stars' => 0,
    'completed' => false,
    'questionCount' => null,
])

@php
    $count = $questionCount ?? $topic->questions_count ?? null;
    $earnedStars = max(0, min(3, (int) $stars));
@endphp

<article class="card-tactile-interactive p-5 flex flex-col justify-between gap-4">
    <div class="space-y-3">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="font-counter inline-flex items-center justify-center min-w-[2.5rem] h-10 px-2 rounded-[10px] border-2 border-[#132742] bg-[#1E3A5F] text-white text-sm font-bold shadow-[0_2px_0_#132742]">
                    S{{ str_pad((string) ($topic->stage_number ?? 1), 2, '0', STR_PAD_LEFT) }}
                </span>
                <div>
                    @if ($categoryShortName)
                        <p class="text-xs font-bold text-[#1E3A5F]">{{ $categoryShortName }}</p>
                    @endif
                    <h3 class="text-base font-extrabold text-[#162231] leading-snug">
                        {{ $topic->name }}
                    </h3>
                </div>
            </div>

            <div class="flex items-center gap-0.5 shrink-0" aria-label="Perolehan {{ $earnedStars }} dari 3 bintang">
                @for ($i = 1; $i <= 3; $i++)
                    <svg class="w-4 h-4 {{ $i <= $earnedStars ? 'text-[#D99B16]' : 'text-[#D4DCE6]' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.16c.969 0 1.371 1.24.588 1.81l-3.366 2.445a1 1 0 00-.364 1.118l1.286 3.955c.3.921-.755 1.688-1.54 1.118l-3.366-2.445a1 1 0 00-1.175 0l-3.366 2.445c-.784.57-1.838-.197-1.539-1.118l1.286-3.955a1 1 0 00-.364-1.118L2.065 9.382c-.783-.57-.38-1.81.588-1.81h4.16a1 1 0 00.95-.69l1.286-3.955z" />
                    </svg>
                @endfor
            </div>
        </div>

        @if (!empty($topic->summary))
            <p class="text-sm text-[#4C5B6E] leading-relaxed">
                {{ $topic->summary }}
            </p>
        @endif
    </div>

    <div class="pt-3 border-t border-[#EAECE4] flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3 text-xs font-semibold text-[#4C5B6E]">
            @if ($count !== null)
                <span class="font-counter">{{ $count }} soal</span>
            @endif
            @if (!empty($topic->estimated_minutes))
                <span>{{ $topic->estimated_minutes }} menit</span>
            @endif
            @if ($completed)
                <span class="px-2 py-0.5 rounded-[6px] bg-[#E8F7EE] text-[#0F5E2C] font-bold">Selesai</span>
            @endif
        </div>

        <x-tactile-button
            :href="route('quiz.topic', ['category' => $categorySlug, 'topic' => $topic->slug])"
            :variant="$completed ? 'surface' : 'indigo'"
            size="sm"
        >
            {{ $completed ? 'Ulangi Stage' : 'Buka Stage' }}
        </x-tactile-button>
    </div>
</article>

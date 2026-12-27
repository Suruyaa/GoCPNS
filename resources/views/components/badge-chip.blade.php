@props([
    'name',
    'description' => null,
    'earned' => false,
    'xpBonus' => null,
    'earnedAt' => null,
])

<div class="rounded-[14px] border-2 p-4 flex items-start gap-3 {{ $earned ? 'bg-[#FDF5DF] border-[#D99B16] shadow-[0_3px_0_#A67308]' : 'bg-[#EAECE4]/60 border-[#D4DCE6] opacity-80' }}">
    <div class="w-10 h-10 shrink-0 rounded-[10px] border-2 flex items-center justify-center {{ $earned ? 'bg-[#D99B16] border-[#A67308] text-[#162231]' : 'bg-[#FFFFFF] border-[#D4DCE6] text-[#4C5B6E]' }}" aria-hidden="true">
        @if ($earned)
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" />
                <path d="M8.5 12.5l2.2 2.2 4.8-5.2" />
            </svg>
        @else
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="11" width="14" height="10" rx="2" />
                <path d="M8 11V7a4 4 0 018 0v4" />
            </svg>
        @endif
    </div>

    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-sm font-extrabold text-[#162231]">{{ $name }}</h3>
            @if ($xpBonus)
                <span class="font-counter text-xs font-bold px-2 py-0.5 rounded-[6px] {{ $earned ? 'bg-[#1E3A5F] text-white' : 'bg-[#FFFFFF] text-[#4C5B6E] border border-[#D4DCE6]' }}">
                    +{{ $xpBonus }} XP
                </span>
            @endif
        </div>
        @if ($description)
            <p class="mt-1 text-xs text-[#4C5B6E] leading-relaxed">{{ $description }}</p>
        @endif
        <p class="mt-1.5 text-[11px] font-bold {{ $earned ? 'text-[#0F5E2C]' : 'text-[#4C5B6E]' }}">
            @if ($earned)
                Tercapai{{ $earnedAt ? ' pada ' . $earnedAt : '' }}
            @else
                Belum terbuka
            @endif
        </p>
    </div>
</div>

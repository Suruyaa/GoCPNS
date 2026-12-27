@php
    $authUser = auth()->user();
    $hudXp = $authUser ? (int) $authUser->xp : (int) ($guestStats['xp'] ?? 0);
    $hudStreak = $authUser ? (int) $authUser->current_streak : (int) ($guestStats['streak'] ?? 0);
    $hudRank = $authUser ? ($authUser->rank_title ?: 'Calon Pejuang') : 'Mode Tamu';
    $hudLevel = $authUser ? (int) ($authUser->level ?: 1) : 1;
@endphp

<div class="flex items-center gap-2" aria-label="Status kemajuan belajar">
    <span class="hud-pill" title="Pangkat ASN saat ini">
        <span class="w-2.5 h-2.5 rounded-full bg-[#1E3A5F]" aria-hidden="true"></span>
        <span class="hidden xl:inline">{{ $hudRank }}</span>
        <span class="font-counter text-[#1E3A5F]">Lv.{{ $hudLevel }}</span>
    </span>

    <span class="hud-pill bg-[#FDF5DF] border-[#D99B16]" title="Total XP terkumpul">
        <span class="font-counter text-[#162231]">{{ number_format($hudXp, 0, ',', '.') }} XP</span>
    </span>

    @if ($hudStreak > 0)
        <span class="hud-pill bg-[#FCECEC] border-[#C22A2A]" title="Streak belajar harian">
            <span class="font-counter text-[#921D1D]">{{ $hudStreak }}h</span>
        </span>
    @endif
</div>

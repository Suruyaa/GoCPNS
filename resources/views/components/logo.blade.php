@props([
    'size' => 'md',
    'showWordmark' => true,
    'subtitle' => null,
])

@php
    $boxSizes = [
        'sm' => 'w-9 h-9',
        'md' => 'w-11 h-11',
        'lg' => 'w-14 h-14',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-xl',
        'lg' => 'text-2xl',
    ];
    $boxClass = $boxSizes[$size] ?? $boxSizes['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg
        class="{{ $boxClass }} shrink-0"
        viewBox="0 0 48 52"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        {{-- Tactile 3D Bottom Shadow --}}
        <rect x="2" y="6" width="44" height="44" rx="12" fill="#132742" />
        {{-- Indigo Nusantara Stamp Body --}}
        <rect x="2" y="2" width="44" height="44" rx="12" fill="#1E3A5F" stroke="#132742" stroke-width="2" />
        {{-- Thin Gold Frame --}}
        <rect x="6" y="6" width="36" height="36" rx="8.5" stroke="#D99B16" stroke-width="1.5" stroke-opacity="0.78" />
        {{-- Bold G Monogram in Gading Batik (#F6F5EF) --}}
        <path
            d="M29.6 18.2C28.1 16.5 26 15.6 23.6 15.6C18.8 15.6 15.4 19.1 15.4 24C15.4 28.9 18.8 32.4 23.8 32.4C27.5 32.4 30.3 30.2 31.1 26.8H24.2V23.2H35.2C35.3 23.8 35.4 24.4 35.4 25.1C35.4 31.7 30.7 36.4 23.8 36.4C16.5 36.4 11.2 31.1 11.2 24C11.2 16.9 16.5 11.6 23.7 11.6C27.3 11.6 30.4 12.9 32.7 15.2L29.6 18.2Z"
            fill="#F6F5EF"
        />
        {{-- Gold Compass Needle Pointing Northeast (Symbol of Lulus ASN) --}}
        <path
            d="M25.5 22.5L36.8 11.2L31.4 24.1L25.5 22.5Z"
            fill="#D99B16"
        />
        <circle cx="24" cy="24" r="2.2" fill="#F6F5EF" stroke="#132742" stroke-width="1" />
    </svg>

    @if ($showWordmark)
        <span class="flex flex-col leading-none">
            <span class="{{ $textClass }} font-extrabold tracking-tight text-[#162231]">
                Go<span class="text-[#1E3A5F]">CPNS</span>
            </span>
            @if ($subtitle)
                <span class="mt-0.5 text-[11px] font-semibold text-[#4C5B6E]">{{ $subtitle }}</span>
            @endif
        </span>
    @endif
</span>

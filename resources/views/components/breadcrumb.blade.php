@props(['items' => []])

@if (!empty($items))
    <nav aria-label="Breadcrumb" class="mb-5">
        <ol class="flex flex-wrap items-center gap-1.5 text-sm font-medium text-[#4C5B6E]">
            @foreach ($items as $index => $item)
                @php
                    $isLast = $index === count($items) - 1;
                    $label = $item['label'] ?? $item['name'] ?? '';
                    $url = $item['url'] ?? null;
                @endphp
                <li class="inline-flex items-center gap-1.5">
                    @if ($index > 0)
                        <span class="text-[#94A3B8]" aria-hidden="true">/</span>
                    @endif

                    @if (!$isLast && $url)
                        <a href="{{ $url }}" class="hover:text-[#1E3A5F] underline-offset-4 hover:underline py-1">
                            {{ $label }}
                        </a>
                    @else
                        <span class="text-[#162231] font-bold" aria-current="page">{{ $label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif

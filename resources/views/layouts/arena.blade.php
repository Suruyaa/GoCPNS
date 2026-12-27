<!DOCTYPE html>
<html lang="id">
<head>
    @php
        $seoRobots = $seoRobots ?? 'noindex, nofollow';
    @endphp
    @include('partials.seo-head')
    @stack('head')
</head>
<body class="bg-[#F6F5EF] text-[#162231] min-h-screen flex flex-col">
    <a href="#arena-main" class="skip-link">Lewati ke arena soal</a>

    <header class="sticky top-0 z-40 bg-[#FFFFFF] border-b-2 border-[#D4DCE6]">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('home') }}" class="shrink-0" aria-label="Kembali ke beranda GoCPNS">
                    <x-logo size="sm" :show-wordmark="false" />
                </a>
                <div class="min-w-0">
                    @yield('arena-header-title')
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @yield('arena-header-actions')
            </div>
        </div>
    </header>

    <main id="arena-main" class="flex-1 w-full">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>

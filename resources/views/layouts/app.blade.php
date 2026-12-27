<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.seo-head')
    @include('partials.schema-jsonld')
    @stack('head')
</head>
<body class="bg-[#F6F5EF] text-[#162231] flex flex-col min-h-screen has-mobile-nav">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @include('partials.navbar')

    @if (session('status') || session('success') || session('error'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4" role="status" aria-live="polite">
            @if (session('success') || session('status'))
                <div class="rounded-[14px] border-2 border-[#15803D] bg-[#E8F7EE] px-4 py-3 text-sm font-semibold text-[#0F5E2C] shadow-[0_3px_0_#0F5E2C]">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-[14px] border-2 border-[#C22A2A] bg-[#FCECEC] px-4 py-3 text-sm font-semibold text-[#921D1D] shadow-[0_3px_0_#921D1D]">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    <main id="main-content" class="flex-1 w-full">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-bottom-nav')

    @stack('scripts')
</body>
</html>

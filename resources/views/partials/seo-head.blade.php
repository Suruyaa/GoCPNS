@php
    $metaTitle = $seoTitle ?? ($title ?? 'GoCPNS: Latihan Soal, Tryout CAT BKN, dan Arsip Materi CPNS');
    $metaDesc = $seoDescription ?? 'Platform latihan soal TWK, TIU, TKP, SKB, simulasi Tryout CAT BKN 110 soal, dan arsip materi CPNS terstruktur bergaya game taktil.';
    $canonicalUrl = $seoCanonical ?? url()->current();
    $ogType = $seoType ?? 'website';
    $ogImage = $seoImage ?? asset('og-image.svg');
    $robotsDirective = $seoRobots ?? 'index, follow';
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
<meta name="robots" content="{{ $robotsDirective }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="GoCPNS">
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $ogImage }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Favicon --}}
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<meta name="theme-color" content="#1E3A5F">

{{-- Typography: Plus Jakarta Sans + JetBrains Mono --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])

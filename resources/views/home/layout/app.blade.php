<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Taj Technology Ltd — Bangladesh's premium elevator, escalator &amp; vertical transport specialists. 500+ installations, 24/7 support.">
    <meta name="keywords"    content="elevator Bangladesh, lift company Dhaka, escalator Bangladesh, Taj Technology, dumbwaiter">
    <meta name="theme-color" content="#0D1F1A">

    {{-- Open Graph --}}
    <meta property="og:title"       content="Taj Technology Ltd — Elevating Lives, One Floor at a Time">
    <meta property="og:description" content="Premium elevator &amp; escalator solutions across Bangladesh.">
    <meta property="og:type"        content="website">

    <title>@yield('title', 'Taj Technology Ltd — Elevating Lives, One Floor at a Time')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- CSS Files --}}
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back-to-top.css') }}">

    @stack('styles')
</head>
<body>

    {{-- ════════════════════════════════════════
         NAVBAR
         ════════════════════════════════════════ --}}
    @include('home.components.navbar')

    {{-- ════════════════════════════════════════
         PAGE CONTENT
         ════════════════════════════════════════ --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- ════════════════════════════════════════
         FOOTER
         ════════════════════════════════════════ --}}
    @include('home.components.footer')

    {{-- ════════════════════════════════════════
         BACK TO TOP
         ════════════════════════════════════════ --}}
    <button id="backToTop" aria-label="Back to top" title="Back to top">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    {{-- ════════════════════════════════════════
         FLOATING CTAs
         ════════════════════════════════════════ --}}
    <div id="floatCta" aria-label="Quick contact">
        <a href="https://wa.me/8801310340173?text=Hello%2C+I+am+interested+in+your+elevator+services."
           class="float-btn float-wa"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat on WhatsApp">
            <span class="fb-icon">💬</span> WhatsApp
        </a>
        <a href="#contact" class="float-btn float-quote" aria-label="Get a free quote">
            <span class="fb-icon">📋</span> Get a Quote
        </a>
    </div>

    {{-- JS --}}
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
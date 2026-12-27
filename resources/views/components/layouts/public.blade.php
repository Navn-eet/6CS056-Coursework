{{-- Public shell for every public page: design header and footer, theme pre-paint script, skip link. --}}
@props(['title' => 'NRN Connect', 'landing' => false, 'description' => null])

@php
    $navLinks = [
        'Home' => route('home'),
        'Features' => route('public.features'),
        'Pricing' => route('public.pricing'),
        'FAQs' => route('public.faqs'),
        'Announcements' => route('public.announcements'),
        'Contact' => route('public.contact'),
    ];
    $legalLinks = [
        'Terms' => route('public.legal', ['page' => 'terms']),
        'Privacy' => route('public.legal', ['page' => 'privacy']),
        'Subscription policy' => route('public.legal', ['page' => 'subscription-policy']),
        'Cookies' => route('public.legal', ['page' => 'cookies']),
        'Acceptable use' => route('public.legal', ['page' => 'acceptable-use']),
    ];
    $menuLinks = $navLinks + ['About us' => route('public.about')] + $legalLinks;
    $defaultDescription = 'NRN Connect is remote property management for rent, tenants, maintenance and owner reporting across Nepal.';
    $routeDescriptions = [
        'home' => 'NRN Connect is remote property management for rent, tenants, maintenance and owner reporting across Nepal.',
        'public.about' => 'Learn about NRN Connect, a remote property management platform for properties across Nepal.',
        'public.features' => 'Explore NRN Connect features for rent, tenants, maintenance and owner reporting across Nepal.',
        'public.pricing' => 'Compare NRN Connect subscription plans, with prices in Nepali rupees (NPR), for small and growing portfolios.',
        'public.faqs' => 'Answers to common questions about NRN Connect registration, subscriptions, rent, maintenance and security.',
        'public.announcements' => 'Service status, maintenance windows, new features and policy updates from NRN Connect.',
        'public.contact' => 'Contact the NRN Connect team with a question about plans, registration or your account.',
        'public.legal' => 'Terms, privacy, subscription, cookie and acceptable use policies for NRN Connect.',
    ];
    $metaDescription = $description ?? ($routeDescriptions[Route::currentRouteName()] ?? $defaultDescription);
    $canonicalUrl = url()->current();
    $breadcrumbJsonld = $landing ? null : [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => trim(explode('|', $title)[0]), 'item' => $canonicalUrl],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#F4F7FB">
    <meta property="og:site_name" content="NRN Connect">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if ($breadcrumbJsonld)
        <script type="application/ld+json">{!! json_encode($breadcrumbJsonld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
    @stack('jsonld')

    {{-- Applies saved theme before first paint to avoid a flash of the wrong palette. --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('nrn.theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    {{ $head ?? '' }}

    @php
        $manifestPath = public_path('build/manifest.json');
        $inlineCss = $landing && ! \Illuminate\Support\Facades\Vite::isRunningHot() && is_file($manifestPath);
    @endphp
    @if ($inlineCss)
        <style>{!! str_ireplace('</style', '<\/style', \Illuminate\Support\Facades\Vite::content('resources/css/app.css') . "\n" . \Illuminate\Support\Facades\Vite::content('resources/css/landing.css')) !!}</style>
        @vite(['resources/js/app.js'])
    @else
        @unless ($landing)
            {{-- Above-the-fold fonts of the subpages: logo and body text, plus the bold heading face only where a page uses it. --}}
            @php
                $preloadFonts = ['inter/files/inter-latin-400-normal', 'kaushan-script/files/kaushan-script-latin-400-normal'];

                if (request()->routeIs('public.pricing', 'public.about', 'public.features')) {
                    $preloadFonts[] = 'inter-tight/files/inter-tight-latin-700-normal';
                }
            @endphp
            @foreach ($preloadFonts as $font)
                <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/'.$font.'.woff2') }}">
            @endforeach
        @endunless
        @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#F4F7FB] font-sans text-ink antialiased dark:bg-[#0B0D12]">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Skip to content
    </a>

    <!-- Fixed Header -->
    <header class="site-header{{ $landing ? '' : ' site-header--page' }}" id="site-header">
        <div class="header-left-wrap">
            <div class="header-pill header-pill--left">
                <a href="{{ route('home') }}" class="brand-logo" aria-label="NRN Connect home">
                    <span>NRN Connect</span><span class="brand-dot" aria-hidden="true"></span>
                </a>
                <nav class="header-nav" aria-label="Primary">
                    @foreach ($navLinks as $label => $href)
                        <a href="{{ $href }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <details class="more-menu" id="more-menu">
                    <summary class="more-btn" aria-label="Expand navigation menu">
                        <svg viewBox="0 0 4 18" aria-hidden="true">
                            <circle cx="2" cy="2" r="1.8"></circle>
                            <circle cx="2" cy="9" r="1.8"></circle>
                            <circle cx="2" cy="16" r="1.8"></circle>
                        </svg>
                    </summary>
                    <div class="nav-menu" id="nav-menu">
                        @foreach ($menuLinks as $label => $href)
                            <a href="{{ $href }}" @class(['nav-menu-dup' => array_key_exists($label, $navLinks)])><span>{{ $label }}</span><span aria-hidden="true">→</span></a>
                        @endforeach
                    </div>
                </details>
            </div>
        </div>

        <div class="header-pill header-pill--right">
            <button type="button" class="theme-toggle" id="theme-toggle" data-theme-toggle aria-label="Toggle dark mode" aria-pressed="false">
                <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
                <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                </svg>
            </button>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="login-link">Login</a>
            @endif
            <a href="{{ route('public.pricing') }}" class="try-chip">Get Started</a>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="w-full{{ $landing ? '' : ' public-page space-y-10 pt-28 pb-12 sm:space-y-12 sm:pt-32 sm:pb-16' }}">
        {{ $slot }}
    </main>

    <footer class="footer-wrap" id="footer">
        <div class="footer-panel">
            <div class="footer-top-bar">
                <span class="footer-meta-loc">Kathmandu · Lalitpur · Pokhara</span>
            </div>

            <div class="footer-cta-row">
                <h2 class="footer-h2">Ready to bring calm to your property?</h2>
                <div>
                    <a href="{{ route('public.contact') }}" class="footer-btn-primary">Contact us</a>
                </div>
            </div>

            <div class="footer-cols">
                <div>
                    <a href="{{ route('home') }}" class="footer-brand-logo">NRN Connect<span class="brand-dot" aria-hidden="true"></span></a>
                    <p class="footer-brand-copy">
                        Remote property management for rent, tenants, maintenance and owner reporting across Nepal.
                    </p>
                </div>
                <div>
                    <h3 class="footer-col-title">Platform</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('public.features') }}">Features</a></li>
                        <li><a href="{{ route('home') }}#timeline">Dashboard</a></li>
                        <li><a href="{{ route('public.pricing') }}">Pricing</a></li>
                        <li><a href="{{ route('public.faqs') }}">FAQs</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-col-title">Company</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('public.about') }}">About us</a></li>
                        <li><a href="{{ route('public.announcements') }}">Announcements</a></li>
                        <li><a href="{{ route('public.contact') }}">Contact us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-col-title">Legal</h3>
                    <ul class="footer-links">
                        @foreach ($legalLinks as $label => $href)
                            <li><a href="{{ $href }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="footer-mega-wrap" aria-hidden="true">
                <span class="footer-mega-logo">NRN Connect<span class="footer-mega-dot"></span></span>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} NRN Connect. All rights reserved.</span>
                <span>Built for properties across Nepal.</span>
            </div>
        </div>
    </footer>

    {{ $scripts ?? '' }}
</body>
</html>

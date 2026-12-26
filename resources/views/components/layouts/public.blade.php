{{-- Public shell: floating three-cluster header, full-bleed main, obsidian footer. --}}
@props(['title' => 'NRN Connect'])

@php
    $home = route('home');
    $links = [
        'Home' => $home,
        'About' => route('public.about'),
        'Features' => route('public.features'),
        'Pricing' => route('public.pricing'),
        'FAQs' => route('public.faqs'),
        'Announcements' => route('public.announcements'),
        'Contact' => route('public.contact'),
    ];
    $cta = ['Get Started', route('public.pricing')];
    $frost = 'h-14 items-center rounded-2xl border border-line bg-[#EAEFF6]/80 backdrop-blur-md dark:bg-[#181C25]/85';
    $focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $footerLink = "rounded text-white/80 transition-colors hover:text-white {$focus}";
    $legalPages = [
        'Terms' => 'terms',
        'Privacy' => 'privacy',
        'Subscription policy' => 'subscription-policy',
        'Cookies' => 'cookies',
        'Acceptable use' => 'acceptable-use',
    ];
    $legalLinks = [];
    foreach ($legalPages as $label => $slug) {
        $legalLinks[$label] = route('public.legal', ['page' => $slug]);
    }
    $columns = [
        'Platform' => ['Features' => route('public.features'), 'Pricing' => route('public.pricing'), 'Home' => $home],
        'Company' => ['About us' => route('public.about'), 'Announcements' => route('public.announcements')],
        'Support' => ['Contact us' => route('public.contact'), 'FAQs' => route('public.faqs')],
        'Legal' => $legalLinks,
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Kaushan+Script&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="min-h-screen bg-[#F4F7FB] font-sans text-ink antialiased dark:bg-[#0B0D12]">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Skip to content
    </a>

    <header class="pointer-events-none fixed inset-x-[clamp(1rem,5.9vw,5.625rem)] top-6 z-20 flex items-center justify-between gap-1.5 sm:gap-3">
        <a href="{{ $home }}" aria-label="NRN Connect home" class="{{ $frost }} pointer-events-auto inline-flex px-2.5 text-ink sm:px-4 {{ $focus }}">
            <x-brand-logo variant="script" class="text-base sm:text-2xl" />
        </a>

        <nav aria-label="Primary" class="{{ $frost }} pointer-events-auto hidden gap-4 px-5 text-sm text-ink lg:flex xl:gap-6 xl:px-6 xl:text-base">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="whitespace-nowrap rounded transition-opacity hover:opacity-55 {{ $focus }}">{{ $label }}</a>
            @endforeach
        </nav>

        <details class="pointer-events-auto relative lg:hidden">
            <summary class="{{ $frost }} inline-flex cursor-pointer list-none px-2.5 text-ink sm:px-3 {{ $focus }}" aria-label="Menu">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </summary>
            <nav aria-label="Primary mobile" class="absolute right-0 top-16 flex w-56 flex-col rounded-2xl border border-line bg-surface p-2 shadow-lg">
                @foreach ($links as $label => $href)
                    <a href="{{ $href }}" class="rounded-xl px-3 py-2 text-ink hover:bg-soft {{ $focus }}">{{ $label }}</a>
                @endforeach
            </nav>
        </details>

        <div class="{{ $frost }} pointer-events-auto flex gap-1.5 px-1.5 text-sm text-ink sm:gap-3 sm:px-2 sm:pl-3 sm:text-base">
            <button type="button" data-theme-toggle class="inline-flex size-8 items-center justify-center rounded-[10px] bg-[#808A9E]/15 hover:bg-[#808A9E]/25 sm:size-9 {{ $focus }}" aria-label="Toggle dark mode">
                <svg class="size-[18px] dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <svg class="hidden size-[18px] dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                </svg>
            </button>

            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="hidden rounded transition-opacity hover:opacity-55 sm:inline {{ $focus }}">Login</a>
            @endif

            <a href="{{ $cta[1] }}" class="inline-flex items-center whitespace-nowrap rounded-full bg-primary px-3 py-2 text-on-primary transition-opacity hover:opacity-85 sm:px-4 {{ $focus }}">{{ $cta[0] }}</a>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="w-full pt-24">
        {{ $slot }}
    </main>

    <footer id="footer" class="w-full p-3 sm:p-6">
        <div class="overflow-hidden rounded-[32px] bg-[#111318] px-6 py-8 text-white sm:px-12">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-8">
                <x-badge variant="success" :dot="true">For owners abroad</x-badge>
                <p class="font-mono text-xs text-white/50">Nepal · Rent in NPR (Rs.)</p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-6 border-b border-white/10 py-10">
                <h2 class="max-w-xl font-display text-3xl font-semibold tracking-tight sm:text-4xl">Ready to bring calm to your property?</h2>
                <a href="{{ $cta[1] }}" class="rounded-xl bg-[#FF5512] px-6 py-3 font-semibold text-[#111318] hover:opacity-90 {{ $focus }}">{{ $cta[0] }}</a>
            </div>

            <div class="grid grid-cols-2 gap-8 py-10 md:grid-cols-6">
                <div class="col-span-2">
                    <x-brand-logo variant="script" class="text-2xl" />
                    <p class="mt-4 max-w-xs text-sm text-white/60">Remote property management for rent, leases, maintenance and owner reporting.</p>
                </div>
                @foreach ($columns as $heading => $items)
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-white/50">{{ $heading }}</h3>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($items as $label => $href)
                                <li>
                                    <a href="{{ $href }}" class="{{ $footerLink }}">{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <p class="pb-6 text-center" aria-hidden="true">
                <span class="inline-block -skew-x-6 whitespace-nowrap font-script text-[clamp(3rem,13vw,13rem)] leading-none">NRN Connect<span class="ml-2 inline-block size-[0.12em] rounded-full bg-[#FF5512]"></span></span>
            </p>

            <div class="flex flex-col gap-2 border-t border-white/10 pt-6 text-xs text-white/50 sm:flex-row sm:justify-between">
                <span>&copy; {{ date('Y') }} NRN Connect. All rights reserved.</span>
                <span>6CS056 Advanced Full Stack Development</span>
            </div>
        </div>
    </footer>
</body>
</html>

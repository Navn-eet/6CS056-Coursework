{{-- Portal shell. Slots: switcher, tabs, search, notifications. $counts: nav badge numbers keyed by route name. --}}
@props(['title' => 'Dashboard', 'counts' => []])

@php
    // [route name, label, icon, badge style]
    $navGroups = [
        'Workspace' => [
            ['dashboard', 'Overview', 'dashboard', 'count'],
            ['properties.index', 'Properties', 'home_work', 'count'],
            ['units.index', 'Units & Leases', 'key', 'count'],
            ['tenants.index', 'Tenants', 'group', 'count'],
        ],
        'Operations' => [
            ['maintenance.index', 'Maintenance', 'build', 'alert'],
            ['financials.index', 'Financials', 'payments', 'count'],
            ['documents.index', 'Documents', 'folder_open', 'count'],
        ],
    ];
    $navBase = 'flex items-center justify-between gap-2 rounded-full px-4 py-2 text-sm font-medium transition-colors duration-[120ms] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $navIdle = 'text-muted hover:bg-surface hover:text-ink';
    $round = 'inline-flex size-10 shrink-0 items-center justify-center rounded-full border border-line bg-surface text-ink shadow-sm transition-colors duration-[120ms] hover:border-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $small = 'inline-flex size-8 shrink-0 items-center justify-center rounded-full border border-line bg-surface text-muted hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $segment = 'h-8 rounded-full px-3 text-xs font-medium text-muted transition-colors duration-[120ms] hover:bg-soft aria-pressed:bg-primary aria-pressed:text-on-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $userName = auth()->user()?->name ?? 'Guest';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · NRN Connect</title>

    {{-- Applies saved theme and sidebar state before first paint to avoid a flash. --}}
    <script>
        (function () {
            var root = document.documentElement;
            try {
                if (localStorage.getItem('nrn.theme') === 'dark') {
                    root.classList.add('dark');
                }
            } catch (e) {}
            var sidebar = null;
            try {
                sidebar = localStorage.getItem('nrn.sidebar');
            } catch (e) {}
            if (sidebar !== 'expanded' && sidebar !== 'rail' && sidebar !== 'closed') {
                sidebar = window.innerWidth < 1024 ? 'closed' : 'expanded';
            }
            root.setAttribute('data-sidebar', sidebar);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Skip to content
    </a>

    <div class="flex min-h-screen">

        {{-- Sidebar: expanded (256px), rail (72px) or closed (off-canvas). Mode lives on <html data-sidebar>. --}}
        <aside id="app-sidebar" aria-label="Primary" class="flex shrink-0 flex-col justify-between gap-6 border-r border-line bg-[#F8F9FB] p-4 dark:bg-[#181A1E]">
            <div class="flex flex-col gap-6">
                <div class="flex items-center justify-between gap-2 px-1 pt-1">
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" aria-label="NRN Connect" class="rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                        <x-brand-logo variant="circle" />
                    </a>
                    <div data-sidebar-label>
                        <button type="button" data-sidebar-mode="rail" class="{{ $small }} max-lg:hidden!" aria-label="Collapse sidebar to icon rail">
                            <span class="material-symbols-outlined text-[18px]!" aria-hidden="true">chevron_left</span>
                        </button>
                        <button type="button" data-sidebar-mode="closed" class="{{ $small }} lg:hidden!" aria-label="Close sidebar">
                            <span class="material-symbols-outlined text-[18px]!" aria-hidden="true">close</span>
                        </button>
                    </div>
                </div>

                <div data-sidebar-label>
                    @isset($switcher)
                        {{ $switcher }}
                    @else
                        <div class="flex items-center justify-between gap-2 rounded-2xl border border-line bg-surface px-4 py-2 shadow-sm">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-md bg-soft text-accent">
                                    <span class="material-symbols-outlined text-[16px]!" aria-hidden="true">domain</span>
                                </span>
                                <span class="flex min-w-0 flex-col">
                                    <span class="text-xs font-semibold text-ink">All Properties</span>
                                    <span class="truncate text-xs text-muted">NRN Connect portfolio</span>
                                </span>
                            </span>
                            <span class="material-symbols-outlined shrink-0 text-[18px]! text-muted" aria-hidden="true">unfold_more</span>
                        </div>
                    @endisset
                </div>

                <nav aria-label="Workspace sections" class="flex flex-col gap-4">
                    @foreach ($navGroups as $group => $items)
                        <div class="flex flex-col gap-1">
                            <span class="px-2 pb-1 text-xs font-medium text-muted" data-sidebar-label>{{ $group }}</span>
                            @foreach ($items as [$routeName, $label, $icon, $style])
                                @php
                                    $exists = Route::has($routeName);
                                    $active = $exists && request()->routeIs($routeName);
                                    $count = $counts[$routeName] ?? null;
                                @endphp
                                {{-- A section without a route yet is shown as plain text, never as a broken link. --}}
                                <{{ $exists ? 'a' : 'span' }} data-nav-item title="{{ $label }}"
                                    @if ($exists) href="{{ route($routeName) }}" @else aria-disabled="true" @endif
                                    @if ($active) aria-current="page" @endif
                                    @class([$navBase, 'bg-primary text-on-primary shadow-sm' => $active, $navIdle => ! $active])>
                                    <span class="flex items-center gap-2">
                                        <span class="material-symbols-outlined shrink-0 text-[20px]!" aria-hidden="true">{{ $icon }}</span>
                                        <span data-sidebar-label>{{ $label }}</span>
                                    </span>
                                    @if ($count !== null)
                                        <span data-sidebar-label @class(['text-xs tabular-nums', 'inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-[#5B3DF5] px-1 text-white' => $style === 'alert'])>{{ $count }}</span>
                                    @endif
                                </{{ $exists ? 'a' : 'span' }}>
                            @endforeach
                        </div>
                    @endforeach
                </nav>
            </div>

            <div class="flex flex-col gap-2 border-t border-line pt-4">
                <{{ Route::has('settings') ? 'a' : 'span' }} data-nav-item title="Settings"
                    @if (Route::has('settings')) href="{{ route('settings') }}" @else aria-disabled="true" @endif
                    class="{{ $navBase }} {{ $navIdle }}">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined shrink-0 text-[20px]!" aria-hidden="true">settings</span>
                        <span data-sidebar-label>Settings</span>
                    </span>
                </{{ Route::has('settings') ? 'a' : 'span' }}>

                <div data-sidebar-rail-only class="justify-center">
                    <button type="button" data-sidebar-mode="expanded" class="{{ $round }}" aria-label="Expand sidebar">
                        <span class="material-symbols-outlined text-[18px]!" aria-hidden="true">chevron_right</span>
                    </button>
                </div>

                <div class="flex items-center justify-center gap-2 py-1">
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-line bg-soft text-sm font-semibold text-ink" aria-hidden="true">{{ mb_strtoupper(mb_substr($userName, 0, 1)) }}</span>
                    <div class="flex min-w-0 flex-1 flex-col" data-sidebar-label>
                        <span class="truncate text-xs font-semibold text-ink">{{ $userName }}</span>
                        <span class="truncate text-xs text-muted">{{ auth()->user()?->email ?? 'Not signed in' }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Frameless floating top bar --}}
            <header class="flex flex-wrap items-center justify-between gap-4 px-4 pb-2 pt-6 sm:px-6">
                <div class="flex min-w-0 flex-wrap items-center gap-2">
                    <button type="button" data-sidebar-mode="expanded" class="{{ $round }}" aria-label="Open sidebar" title="Open sidebar">
                        <span class="material-symbols-outlined text-[20px]!" aria-hidden="true">dock_to_right</span>
                    </button>
                    <nav aria-label="View navigation" class="flex min-w-0 flex-wrap items-center gap-1">
                        @isset($tabs)
                            {{ $tabs }}
                        @else
                            <span class="inline-flex h-10 items-center gap-1 rounded-full bg-primary px-4 text-sm font-medium text-on-primary shadow-sm">
                                <span class="material-symbols-outlined text-[18px]!" aria-hidden="true">dashboard</span>
                                {{ $title }}
                            </span>
                        @endisset
                    </nav>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @isset($search)
                        <div class="min-w-0">{{ $search }}</div>
                    @endisset

                    <div class="hidden h-10 items-center gap-1 rounded-full border border-line bg-surface px-1 shadow-sm lg:inline-flex" role="group" aria-label="Sidebar mode">
                        <button type="button" data-sidebar-mode="expanded" class="{{ $segment }}" aria-pressed="false">Expanded</button>
                        <button type="button" data-sidebar-mode="rail" class="{{ $segment }}" aria-pressed="false">Rail</button>
                        <button type="button" data-sidebar-mode="closed" class="{{ $segment }}" aria-pressed="false">Closed</button>
                    </div>

                    <button type="button" data-theme-toggle class="{{ $round }}" aria-label="Toggle dark mode">
                        <span class="material-symbols-outlined text-[20px]! dark:hidden!" aria-hidden="true">dark_mode</span>
                        <span class="material-symbols-outlined hidden! text-[20px]! dark:inline-block!" aria-hidden="true">light_mode</span>
                    </button>

                    @isset($notifications)
                        {{ $notifications }}
                    @else
                        <button type="button" class="{{ $round }}" aria-label="Notifications">
                            <span class="material-symbols-outlined text-[20px]!" aria-hidden="true">notifications</span>
                        </button>
                    @endisset
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 px-4 pb-6 pt-2 sm:px-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

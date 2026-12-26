{{-- Landing page: design markup ported 1:1 and wired to live pricing, FAQ, announcements and contact data. --}}
@push('jsonld')
    @php
        $siteDescription = 'NRN Connect is remote property management for rent, tenants, maintenance and owner reporting across Nepal.';
        $jsonld = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'NRN Connect',
                'url' => route('home'),
                'description' => $siteDescription,
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => 'NRN Connect',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => route('home'),
                'description' => $siteDescription,
            ],
        ];
        if ($faqs->isNotEmpty()) {
            $jsonld[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($faqs)->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->values()->all(),
            ];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

<x-layouts.public :landing="true" title="NRN Connect | Remote property management for Nepal">

  <!-- Squircle SVG clipPath (exponent 4.2 superellipse) -->
  <svg width="0" height="0" style="position:absolute;pointer-events:none" aria-hidden="true">
    <defs>
      <clipPath id="squircle-clip" clipPathUnits="objectBoundingBox">
        <path id="squircle-path" d="M 1 0.5 C 1 0.9 0.9 1 0.5 1 C 0.1 1 0 0.9 0 0.5 C 0 0.1 0.1 0 0.5 0 C 0.9 0 1 0.1 1 0.5 Z"></path>
      </clipPath>
    </defs>
  </svg>

  <!-- Section 1: Hero -->
  <section class="hero" id="top" aria-label="NRN Connect hero">
    <canvas id="hero-canvas" aria-hidden="true"></canvas>

    <div class="hero-content">
      <h1 class="hero-headline" aria-label="Crafted for Properties">
        <span class="hero-line-mask"><span class="hero-line-inner">Crafted for</span></span>
        <span class="hero-line-mask"><span class="hero-line-inner">Properties</span></span>
      </h1>

      <div class="hero-right">
        <p class="hero-sub">
          NRN Connect, remote property<br>management for Nepal.
        </p>
        <a href="{{ route('public.pricing') }}" class="hero-cta">Get Started</a>
      </div>
    </div>
  </section>

  <!-- Section 2: Logo Ticker -->
  <section class="ticker-section" id="tickers" aria-label="Properties across Nepal">
    <p class="ticker-caption">Built for properties across Nepal</p>
    <div class="ticker-strip">
      <div class="ticker-track" id="ticker-track">
        <div class="ticker-list" id="ticker-list">
          <span class="ticker-item logo-oakridge">Thamel Residency</span>
          <span class="ticker-item logo-meridian">ANNAPURNA COURT</span>
          <span class="ticker-item logo-harborline">PHEWA HOMES</span>
          <span class="ticker-item logo-crestview">PATAN CREST</span>
          <span class="ticker-item logo-verdan">SHERPA LODGE</span>
          <span class="ticker-item logo-havenco">Himal &amp; Co</span>
          <span class="ticker-item logo-brickstone">NEWA HOMES</span>
          <span class="ticker-item logo-alderway">Pokhara Ridge</span>
        </div>
      </div>
    </div>
    <button type="button" class="ticker-pause" id="ticker-pause" aria-pressed="false">Pause ticker</button>
  </section>

  <!-- Section 3: NRN Connect Portfolio Dashboard -> Statement (FLIP) -->
  <section class="timeline-statement" id="timeline" aria-label="NRN Connect portfolio dashboard">
    <div class="timeline-wrap">
      <div class="timeline-box" id="timeline-box">
        <div class="hero-mac-lid">
          <div class="macbook-notch" aria-hidden="true">
            <span class="macbook-cam"></span>
          </div>
          <div class="hero-mac-screen" id="hero-mac-screen">
            <div class="v5-embed" id="v5-embed" aria-label="NRN Connect Property Management Dashboard">
              <!-- Sidebar -->
              <aside class="v5-aside" inert>
                <div class="v5-side-top">
                  <div class="v5-brand-row">
                    <a href="#overview" class="v5-brand-link">
                      <span class="v5-brand-badge"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">apartment</span></span>
                      <span class="v5-brand-title">NRN Connect</span>
                    </a>
                    <span class="v5-icon-circle-sm"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">chevron_left</span></span>
                  </div>
                  <div class="v5-switcher">
                    <span style="display:flex;align-items:center;gap:8px;min-width:0;">
                      <span class="v5-switcher-ico"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:16px;">domain</span></span>
                      <span style="display:flex;flex-direction:column;min-width:0;">
                        <span style="font-size:12px;font-weight:500;color:var(--v5-ink);">All Properties</span>
                        <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">14 buildings · 142 units</span>
                      </span>
                    </span>
                    <span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;color:var(--v5-muted);">unfold_more</span>
                  </div>
                  <nav class="v5-nav">
                    <div class="v5-nav-grp">
                      <span class="v5-nav-kicker">Workspace</span>
                      <a href="#overview" class="v5-nav-item is-active">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;font-variation-settings:&#39;FILL&#39; 1;">dashboard</span><span>Overview</span></span>
                      </a>
                      <a href="#properties" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">home_work</span><span>Properties</span></span>
                        <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">14</span>
                      </a>
                      <a href="#units" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">key</span><span>Units &amp; Leases</span></span>
                        <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">142</span>
                      </a>
                      <a href="#tenants" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">group</span><span>Tenants</span></span>
                      </a>
                    </div>
                    <div class="v5-nav-grp">
                      <span class="v5-nav-kicker">Operations</span>
                      <a href="#maintenance" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">build</span><span>Maintenance</span></span>
                        <span class="v5-nav-badge">4</span>
                      </a>
                      <a href="#financials" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">payments</span><span>Financials</span></span>
                      </a>
                      <a href="#documents" class="v5-nav-item">
                        <span style="display:flex;align-items:center;gap:8px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">folder_open</span><span>Documents</span></span>
                      </a>
                    </div>
                  </nav>
                </div>
                <div class="v5-side-bot">
                  <a href="#settings" class="v5-nav-item" style="justify-content:flex-start;">
                    <span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">settings</span>
                    <span>Settings</span>
                  </a>
                  <div class="v5-user-row">
                    <img src="{{ asset('images/landing-1.webp') }}" width="800" height="800" loading="lazy" decoding="async" alt="Sita Gurung" class="v5-avatar-36">
                    <div style="display:flex;flex-direction:column;min-width:0;">
                      <span style="font-size:12px;font-weight:500;color:var(--v5-ink);">Sita Gurung</span>
                      <span style="font-size:12px;color:var(--v5-muted);">Property Manager</span>
                    </div>
                  </div>
                </div>
              </aside>

              <!-- Main Workspace -->
              <div class="v5-main-wrap">
                <header class="v5-topbar">
                  <div class="v5-topbar-l">
                    <span class="v5-icon-circle-40"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">dock_to_right</span></span>
                    <nav class="v5-pill-nav" aria-label="Dashboard views">
                      <button type="button" class="v5-pill-tab is-active" aria-pressed="true" aria-controls="v5-panel-overview"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">dashboard</span><span>Dashboard</span></button>
                      <button type="button" class="v5-pill-tab" aria-pressed="false" aria-controls="v5-panel-properties"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">home_work</span><span>Properties</span></button>
                      <button type="button" class="v5-pill-tab" aria-pressed="false" aria-controls="v5-panel-tenants"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">group</span><span>Tenants</span></button>
                      <button type="button" class="v5-pill-tab" aria-pressed="false" aria-controls="v5-panel-reports"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">flag</span><span>Reports</span></button>
                    </nav>
                  </div>
                  <div class="v5-topbar-r" inert>
                    <div class="v5-shell-sw">
                      <span class="v5-shell-btn is-active" style="display:inline-flex;align-items:center;">Expanded</span>
                      <span class="v5-shell-btn" style="display:inline-flex;align-items:center;">Rail</span>
                      <span class="v5-shell-btn" style="display:inline-flex;align-items:center;">Closed</span>
                    </div>
                    <div class="v5-av-stack">
                      <img src="{{ asset('images/landing-1.webp') }}" width="800" height="800" loading="lazy" decoding="async" alt="Sita Gurung" class="v5-av-ring">
                      <img src="{{ asset('images/landing-2.webp') }}" width="800" height="800" loading="lazy" decoding="async" alt="Ram Shrestha" class="v5-av-ring">
                      <span class="v5-av-more">12+</span>
                    </div>
                    <span class="v5-icon-circle-40"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">light_mode</span></span>
                    <span class="v5-icon-circle-40">
                      <span class="material-symbols-outlined" aria-hidden="true" style="font-size:20px;">notifications</span>
                      <span style="position:absolute;top:10px;right:10px;width:8px;height:8px;border-radius:9999px;background:#F97316;"></span>
                    </span>
                  </div>
                </header>

                <main class="v5-content v5-views">
                  <div class="v5-panel v5-panel-overview is-active" id="v5-panel-overview">
                  <div class="v5-greet-row">
                    <div style="display:flex;flex-direction:column;gap:4px;">
                      <h2 class="v5-h1">Good morning, Sita!</h2>
                      <div style="display:inline-flex;align-items:center;gap:4px;font-size:12px;color:var(--v5-muted);">
                        <span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;color:#FACC15;">partly_cloudy_day</span>
                        <span style="font-weight:500;color:var(--v5-ink);font-variant-numeric:tabular-nums;">18°C</span>
                        <span>·</span>
                        <span>Kathmandu, Nepal · Thu, Dec 17</span>
                      </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                      <label class="v5-search-wrap">
                        <span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;color:var(--v5-muted);position:absolute;left:14px;">search</span>
                        <input type="search" name="preview_search" readonly value tabindex="-1" placeholder="Search properties, units..." aria-label="Search properties and units" class="v5-search-input">
                      </label>
                      <button type="button" class="v5-new-btn" tabindex="-1">
                        <span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">add</span>
                        <span>New property</span>
                      </button>
                    </div>
                  </div>

                  <!-- ROW 1: Rent Revenue (8 cols) + Calendar (4 cols) -->
                  <section class="v5-grid-12">
                    <article class="v5-card v5-col-8" data-dash-card="0">
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;">
                        <h2 class="v5-card-title">Rent Revenue</h2>
                        <div style="display:flex;align-items:center;gap:4px;">
                          <div class="v5-seg">
                            <span class="v5-seg-btn" style="display:inline-flex;align-items:center;">Weekly</span>
                            <span class="v5-seg-btn" style="display:inline-flex;align-items:center;">Monthly</span>
                            <span class="v5-seg-btn is-active" style="display:inline-flex;align-items:center;">Yearly</span>
                          </div>
                          <span class="v5-icon-circle-sm" style="width:36px;height:36px;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">filter_list</span></span>
                        </div>
                      </div>
                      <div style="display:flex;flex-direction:column;align-items:flex-start;gap:4px;">
                        <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:32px;line-height:40px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;"><span style="color:var(--v5-muted);">Rs.</span> 284,500</span>
                        <div style="display:flex;align-items:center;gap:8px;">
                          <span class="v5-badge-box"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>+8.3%</span></span>
                          <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">vs Rs. 262,700 last period</span>
                        </div>
                      </div>
                      <div style="display:flex;align-items:flex-end;gap:16px;padding-top:4px;">
                        <div style="display:flex;flex-direction:column;justify-content:space-between;height:160px;padding-bottom:20px;text-align:right;font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;flex-shrink:0;">
                          <span>45k</span><span>30k</span><span>15k</span><span>0</span>
                        </div>
                        <div class="v5-bars-grid">
                          <div class="v5-bar-col"><div style="width:100%;height:128px;border-radius:12px;background:rgba(16,185,129,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Jul</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:80px;border-radius:12px;background:rgba(250,204,21,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap" style="background:rgba(17,19,24,0.6);"></span></div><span style="font-size:12px;color:var(--v5-muted);">Aug</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:112px;border-radius:12px;background:#60A5FA;color:#111318;display:flex;flex-direction:column;align-items:center;justify-content:space-between;padding:6px 0;"><span style="padding:2px 6px;border-radius:10px;background:#fff;font-size:12px;font-weight:500;">+12%</span><span style="font-size:12px;font-weight:500;">Rs. 28k</span></div><span style="font-size:12px;font-weight:500;color:var(--v5-ink);">Sep</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:144px;border-radius:12px;background:rgba(109,74,255,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Oct</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:96px;border-radius:12px;background:rgba(249,115,22,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Nov</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:160px;border-radius:12px;background:#10B981;display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Dec</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:80px;border-radius:12px;background:rgba(96,165,250,0.8);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap" style="background:rgba(17,19,24,0.6);"></span></div><span style="font-size:12px;color:var(--v5-muted);">Jan</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:128px;border-radius:12px;background:#6D4AFF;display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Feb</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:112px;border-radius:12px;background:#FACC15;display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap" style="background:#111318;"></span></div><span style="font-size:12px;color:var(--v5-muted);">Mar</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:160px;border-radius:12px;background:#F97316;display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">Apr</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:96px;border-radius:12px;background:rgba(16,185,129,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap"></span></div><span style="font-size:12px;color:var(--v5-muted);">May</span></div>
                          <div class="v5-bar-col"><div style="width:100%;height:128px;border-radius:12px;background:rgba(96,165,250,0.85);display:flex;justify-content:center;padding-top:6px;"><span class="v5-bar-cap" style="background:rgba(17,19,24,0.6);"></span></div><span style="font-size:12px;color:var(--v5-muted);">Jun</span></div>
                        </div>
                      </div>
                    </article>

                    <article class="v5-card v5-col-4" data-dash-card="3">
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <span class="v5-icon-circle-sm"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:16px;">chevron_left</span></span>
                        <h2 class="v5-card-title">December, 2026</h2>
                        <span class="v5-icon-circle-sm"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:16px;">chevron_right</span></span>
                      </div>
                      <div class="v5-cal-grid">
                        <span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">M</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">T</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">W</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">T</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">F</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">S</span><span style="font-size:12px;font-weight:500;color:var(--v5-muted);padding:4px 0;">S</span>
                        <span class="v5-cal-hatch"></span><span class="v5-cal-cell">1</span><span class="v5-cal-cell">2</span><span class="v5-cal-cell">3</span><span class="v5-cal-cell">4</span><span class="v5-cal-hatch">5</span><span class="v5-cal-hatch">6</span>
                        <span class="v5-cal-cell">7</span><span class="v5-cal-cell">8</span><span class="v5-cal-cell">9</span><span class="v5-cal-cell">10</span><span class="v5-cal-cell">11</span><span class="v5-cal-hatch">12</span><span class="v5-cal-hatch">13</span>
                        <span class="v5-cal-cell">14</span><span class="v5-cal-cell">15</span><span class="v5-cal-cell">16</span><span class="v5-cal-cell" style="background:#8B74FF;color:#0F0A2E;font-weight:600;border-radius:12px;">17</span><span class="v5-cal-cell" style="background:rgba(250,204,21,0.3);border:1px solid #FACC15;font-weight:600;border-radius:12px;">18</span><span class="v5-cal-hatch">19</span><span class="v5-cal-hatch">20</span>
                        <span class="v5-cal-cell">21</span><span class="v5-cal-cell">22</span><span class="v5-cal-cell">23</span><span class="v5-cal-cell">24</span><span class="v5-cal-cell">25</span><span class="v5-cal-hatch">26</span><span class="v5-cal-hatch">27</span>
                      </div>
                      <div style="border-radius:16px;background:rgba(16,185,129,0.2);border:1px solid rgba(16,185,129,0.35);padding:8px 16px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                          <span style="width:36px;height:36px;border-radius:12px;background:#10B981;color:#fff;display:inline-flex;align-items:center;justify-content:center;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;">bar_chart</span></span>
                          <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:24px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;">Rs. 41,200</span>
                        </div>
                        <span class="v5-badge-box" style="background:var(--v5-card-bg);"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>+12.4%</span></span>
                      </div>
                    </article>
                  </section>

                  <!-- ROW 2: Portfolio Value (4) + Unit Occupancy (4) + Upcoming Tours (4) -->
                  <section class="v5-grid-12">
                    <article class="v5-card v5-col-4" data-dash-card="4">
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <h2 class="v5-card-title">Portfolio Value</h2>
                        <span class="v5-chip-pill"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:14px;">add</span><span>Add unit</span></span>
                      </div>
                      <div style="border-radius:16px;overflow:hidden;border:1px solid var(--v5-border);background:var(--v5-soft-bg);">
                        <img src="{{ asset('images/landing-3.webp') }}" width="800" height="447" loading="lazy" decoding="async" alt="Thamel Residency" style="width:100%;height:96px;object-fit:cover;display:block;">
                        <div style="padding:16px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                          <div style="display:flex;flex-direction:column;">
                            <span style="font-size:12px;color:var(--v5-muted);">Thamel Residency</span>
                            <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:20px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;">Rs. 118,400 / mo</span>
                          </div>
                          <span class="v5-badge-box" style="background:var(--v5-card-bg);"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>98%</span></span>
                        </div>
                      </div>
                      <div style="border-radius:16px;background:rgba(96,165,250,0.2);border:1px solid rgba(96,165,250,0.35);padding:8px;display:flex;align-items:center;justify-content:space-between;gap:4px;">
                        <span style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--v5-ink);"><span style="width:8px;height:8px;border-radius:9999px;background:#60A5FA;"></span><span>Patan Crest</span></span>
                        <span style="display:inline-flex;align-items:center;gap:6px;"><span style="padding:2px 6px;border-radius:12px;background:var(--v5-card-bg);border:1px solid rgba(96,165,250,0.4);font-size:12px;font-weight:500;">94%</span><span style="font-size:12px;font-weight:500;font-variant-numeric:tabular-nums;">Rs. 94,200 / mo</span></span>
                      </div>
                    </article>

                    <article class="v5-card v5-col-4" data-dash-card="1">
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <h2 class="v5-card-title">Unit Occupancy</h2>
                        <span class="v5-chip-pill"><span>Last 30 Days</span><span class="material-symbols-outlined" aria-hidden="true" style="font-size:14px;">expand_more</span></span>
                      </div>
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;">
                        <div style="position:relative;width:144px;height:144px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                          <svg viewBox="0 0 144 144" style="width:144px;height:144px;">
                            <circle cx="72" cy="72" r="52" fill="none" stroke="#F97316" stroke-width="22" stroke-dasharray="110 326.7" stroke-dashoffset="-15" transform="rotate(60 72 72)"></circle>
                            <circle cx="72" cy="72" r="52" fill="none" stroke="#10B981" stroke-width="22" stroke-dasharray="86 326.7" stroke-dashoffset="-131" transform="rotate(60 72 72)"></circle>
                            <circle cx="72" cy="72" r="52" fill="none" stroke="#FACC15" stroke-width="22" stroke-dasharray="42 326.7" stroke-dashoffset="-223" transform="rotate(60 72 72)"></circle>
                            <circle cx="72" cy="72" r="52" fill="none" stroke="#60A5FA" stroke-width="22" stroke-dasharray="30 326.7" stroke-dashoffset="-271" transform="rotate(60 72 72)"></circle>
                            <circle cx="72" cy="72" r="52" fill="none" stroke="#6D4AFF" stroke-width="22" stroke-dasharray="28 326.7" stroke-dashoffset="-307" transform="rotate(60 72 72)"></circle>
                          </svg>
                          <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                            <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:24px;font-weight:600;color:var(--v5-ink);line-height:1.15;">142</span>
                            <span style="font-size:12px;color:var(--v5-muted);">Total</span>
                          </div>
                          <div style="position:absolute;top:-8px;right:-8px;padding:4px 8px;border-radius:12px;background:var(--v5-card-bg);color:var(--v5-ink);border:1px solid var(--v5-border);display:flex;align-items:center;gap:4px;font-size:12px;font-weight:600;">
                            <span style="width:6px;height:6px;border-radius:9999px;background:#60A5FA;"></span><span>96.4%</span>
                          </div>
                        </div>
                        <ul style="display:flex;flex-direction:column;gap:4px;flex:1;min-width:0;font-size:12px;">
                          <li style="display:flex;justify-content:space-between;"><span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:9999px;background:#F97316;"></span><span>Residential</span></span><span style="color:var(--v5-muted);">64</span></li>
                          <li style="display:flex;justify-content:space-between;"><span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:9999px;background:#10B981;"></span><span>Long-Term</span></span><span style="color:var(--v5-muted);">48</span></li>
                          <li style="display:flex;justify-content:space-between;"><span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:9999px;background:#FACC15;"></span><span>Renewing</span></span><span style="color:var(--v5-muted);">19</span></li>
                          <li style="display:flex;justify-content:space-between;"><span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:9999px;background:#60A5FA;"></span><span>Notice</span></span><span style="color:var(--v5-muted);">9</span></li>
                          <li style="display:flex;justify-content:space-between;"><span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:9999px;background:#6D4AFF;"></span><span>Vacant</span></span><span style="color:var(--v5-muted);">2</span></li>
                        </ul>
                      </div>
                      <div style="border-radius:16px;background:rgba(109,74,255,0.2);border:1px solid rgba(109,74,255,0.3);padding:6px 10px;display:flex;align-items:center;gap:6px;font-size:12px;color:var(--v5-ink);">
                        <span class="material-symbols-outlined" aria-hidden="true" style="font-size:16px;color:#6D4AFF;">donut_small</span>
                        <span>Two vacant units move in Jan 1.</span>
                      </div>
                    </article>

                    <article class="v5-card v5-col-4" data-dash-card="2">
                      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <h2 class="v5-card-title">Upcoming Tours</h2>
                        <span class="v5-chip-pill"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:14px;">north_east</span><span>View all</span></span>
                      </div>
                      <div style="flex:1;border-radius:16px;background:#FACC15;color:#0B0B0B;padding:16px;display:flex;flex-direction:column;justify-content:space-between;gap:8px;">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                          <div style="display:flex;flex-direction:column;">
                            <span style="font-size:15px;font-weight:600;">Thamel Inspection</span>
                            <span style="font-size:12px;opacity:0.8;">Annual building safety check</span>
                          </div>
                          <span style="padding:2px 8px;border-radius:12px;background:#FFFFFF;color:#111318;font-size:12px;font-weight:500;">In 15 min</span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;padding-top:4px;">
                          <div style="display:flex;align-items:center;gap:4px;">
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:12px;background:rgba(255,255,255,0.85);color:#111318;font-size:12px;font-weight:500;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:14px;">schedule</span><span>10:00</span></span>
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:12px;background:rgba(255,255,255,0.85);color:#111318;font-size:12px;font-weight:500;"><span class="material-symbols-outlined" aria-hidden="true" style="font-size:14px;">calendar_today</span><span>Dec 17</span></span>
                          </div>
                          <div style="display:flex;align-items:center;">
                            <img src="{{ asset('images/landing-1.webp') }}" width="800" height="800" loading="lazy" decoding="async" alt="Sita" style="width:24px;height:24px;border-radius:9999px;object-fit:cover;box-shadow:0 0 0 1px #FACC15;">
                            <img src="{{ asset('images/landing-2.webp') }}" width="800" height="800" loading="lazy" decoding="async" alt="Ram" style="width:24px;height:24px;border-radius:9999px;object-fit:cover;margin-left:-6px;box-shadow:0 0 0 1px #FACC15;">
                          </div>
                        </div>
                      </div>
                      <div style="border-radius:16px;background:var(--v5-soft-bg);border:1px solid var(--v5-border);padding:8px 12px;display:flex;align-items:center;justify-content:space-between;">
                        <div style="display:flex;flex-direction:column;">
                          <span style="font-size:12px;font-weight:500;color:var(--v5-ink);">Patan Crest · Unit 4B</span>
                          <span style="font-size:12px;color:var(--v5-muted);">Tenant tour · Dec 18, 14:00</span>
                        </div>
                        <span class="material-symbols-outlined" aria-hidden="true" style="font-size:18px;color:var(--v5-muted);">chevron_right</span>
                      </div>
                    </article>
                  </section>
                  </div>

                  <!-- Static preview views: no data, switched by the pill tabs -->
                  <div class="v5-panel v5-panel-static" id="v5-panel-properties">
                    <section class="v5-grid-12">
                      <article class="v5-card v5-col-8">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                          <h2 class="v5-card-title">Properties</h2>
                          <span class="v5-chip-pill"><span>14 buildings · 142 units</span></span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <div style="display:flex;flex-direction:column;">
                              <span style="font-size:14px;font-weight:500;color:var(--v5-ink);">Thamel Residency</span>
                              <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">Rs. 118,400 / mo</span>
                            </div>
                            <span class="v5-badge-box"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>98%</span></span>
                          </div>
                          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <div style="display:flex;flex-direction:column;">
                              <span style="font-size:14px;font-weight:500;color:var(--v5-ink);">Patan Crest</span>
                              <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">Rs. 94,200 / mo</span>
                            </div>
                            <span class="v5-badge-box"><span style="width:6px;height:6px;border-radius:9999px;background:#60A5FA;"></span><span>94%</span></span>
                          </div>
                        </div>
                      </article>
                      <article class="v5-card v5-col-4">
                        <h2 class="v5-card-title">Unit Occupancy</h2>
                        <div style="display:flex;flex-direction:column;gap:4px;">
                          <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:32px;line-height:40px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;">142</span>
                          <span style="font-size:12px;color:var(--v5-muted);">Total units · 96.4% occupied</span>
                        </div>
                        <ul style="display:flex;flex-direction:column;gap:6px;font-size:12px;">
                          <li style="display:flex;justify-content:space-between;"><span>Notice</span><span style="color:var(--v5-muted);">9</span></li>
                          <li style="display:flex;justify-content:space-between;"><span>Vacant</span><span style="color:var(--v5-muted);">2</span></li>
                        </ul>
                      </article>
                    </section>
                  </div>

                  <div class="v5-panel v5-panel-static" id="v5-panel-tenants">
                    <section class="v5-grid-12">
                      <article class="v5-card v5-col-8">
                        <h2 class="v5-card-title">Tenants</h2>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <div style="display:flex;flex-direction:column;">
                              <span style="font-size:14px;font-weight:500;color:var(--v5-ink);">Ram Shrestha</span>
                              <span style="font-size:12px;color:var(--v5-muted);">Patan Crest · Unit 4B</span>
                            </div>
                            <span class="v5-badge-box"><span>Dec 18, 14:00</span></span>
                          </div>
                          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <div style="display:flex;flex-direction:column;">
                              <span style="font-size:14px;font-weight:500;color:var(--v5-ink);">Sita Gurung</span>
                              <span style="font-size:12px;color:var(--v5-muted);">Thamel Residency</span>
                            </div>
                            <span class="v5-badge-box"><span>Renewing</span></span>
                          </div>
                        </div>
                      </article>
                      <article class="v5-card v5-col-4">
                        <h2 class="v5-card-title">Leases</h2>
                        <ul style="display:flex;flex-direction:column;gap:6px;font-size:12px;">
                          <li style="display:flex;justify-content:space-between;"><span>Long-Term</span><span style="color:var(--v5-muted);">48</span></li>
                          <li style="display:flex;justify-content:space-between;"><span>Renewing</span><span style="color:var(--v5-muted);">19</span></li>
                          <li style="display:flex;justify-content:space-between;"><span>Notice</span><span style="color:var(--v5-muted);">9</span></li>
                        </ul>
                      </article>
                    </section>
                  </div>

                  <div class="v5-panel v5-panel-static" id="v5-panel-reports">
                    <section class="v5-grid-12">
                      <article class="v5-card v5-col-8">
                        <h2 class="v5-card-title">Rent Revenue</h2>
                        <div style="display:flex;flex-direction:column;align-items:flex-start;gap:4px;">
                          <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:32px;line-height:40px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;"><span style="color:var(--v5-muted);">Rs.</span> 284,500</span>
                          <div style="display:flex;align-items:center;gap:8px;">
                            <span class="v5-badge-box"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>+8.3%</span></span>
                            <span style="font-size:12px;color:var(--v5-muted);font-variant-numeric:tabular-nums;">vs Rs. 262,700 last period</span>
                          </div>
                        </div>
                      </article>
                      <article class="v5-card v5-col-4">
                        <h2 class="v5-card-title">Owner Statements</h2>
                        <div style="display:flex;flex-direction:column;align-items:flex-start;gap:4px;">
                          <span style="font-family:&#39;Plus Jakarta Sans&#39;,sans-serif;font-size:24px;font-weight:600;color:var(--v5-ink);font-variant-numeric:tabular-nums;">Rs. 41,200</span>
                          <span class="v5-badge-box"><span style="width:6px;height:6px;border-radius:9999px;background:#10B981;"></span><span>+12.4%</span></span>
                        </div>
                      </article>
                    </section>
                  </div>
                </main>
              </div>
            </div>
          </div>
        </div>
        <div class="hero-mac-base" aria-hidden="true">
          <span class="hero-mac-lip"></span>
        </div>
        <div class="v5-view-row" id="v5-view-row" role="group" aria-label="Dashboard views" hidden>
          <button type="button" class="v5-view-btn is-active" aria-pressed="true" aria-controls="v5-panel-overview">Dashboard</button>
          <button type="button" class="v5-view-btn" aria-pressed="false" aria-controls="v5-panel-properties">Properties</button>
          <button type="button" class="v5-view-btn" aria-pressed="false" aria-controls="v5-panel-tenants">Tenants</button>
          <button type="button" class="v5-view-btn" aria-pressed="false" aria-controls="v5-panel-reports">Reports</button>
        </div>

        <!-- Exact 1:1 Cloned V5 Dashboard Cards (FLIP from dashboard into sentence below) -->
        <div class="tl-slot" id="tl-slot-0"><div class="tl-block" id="tl-block-0"><div class="tl-block-inner v5-clone-host" id="tl-clone-0"></div></div></div>
        <div class="tl-slot" id="tl-slot-1"><div class="tl-block" id="tl-block-1"><div class="tl-block-inner v5-clone-host" id="tl-clone-1"></div></div></div>
        <div class="tl-slot" id="tl-slot-2"><div class="tl-block" id="tl-block-2"><div class="tl-block-inner v5-clone-host" id="tl-clone-2"></div></div></div>
        <div class="tl-slot" id="tl-slot-3"><div class="tl-block" id="tl-block-3"><div class="tl-block-inner v5-clone-host" id="tl-clone-3"></div></div></div>
        <div class="tl-slot" id="tl-slot-4"><div class="tl-block" id="tl-block-4"><div class="tl-block-inner v5-clone-host" id="tl-clone-4"></div></div></div>
      </div>
    </div>

    <div class="statement-wrap" id="statement">
      <h2 class="statement-h2">
        NRN Connect <span class="inline-slot" id="in-slot-0" aria-hidden="true"></span> is the one property platform where <span class="inline-slot" id="in-slot-1" aria-hidden="true"></span> owners <span class="inline-slot" id="in-slot-2" aria-hidden="true"></span> manage rent, <span class="inline-slot" id="in-slot-3" aria-hidden="true"></span> tenants, and <span class="inline-slot" id="in-slot-4" aria-hidden="true"></span> maintenance remotely.
      </h2>
    </div>
  </section>

  <!-- Section 4: Features -->
  <section class="band" id="features" aria-label="Platform features">
    <div class="band-head">
      <div>
        <p class="band-eyebrow">Platform</p>
        <h2 class="band-title">Built for every role<br>on your team.</h2>
      </div>
      <div class="band-head-right">
        <p class="band-sub">
          Replace scattered notebooks and phone messages with one place for every property, unit and tenant.
        </p>
        <a href="{{ route('public.features') }}" class="view-all-btn">
          <span>View all features</span>
          <span aria-hidden="true">+</span>
        </a>
      </div>
    </div>

    <div class="features-stage" id="features-stage">
      <!-- Left Animated Feature Rail (01–03) -->
      <div class="feature-rail">
        <button type="button" class="feature-item is-active" aria-pressed="true" data-feature-idx="0" data-focus="Rent Revenue · Rs. 284,500 (+8.3%)">
          <div class="feature-item-top">
            <span class="feature-num">01</span>
            <span class="feature-tag">Unit Ledger</span>
          </div>
          <h3 class="feature-title">Rent Ledger</h3>
          <p class="feature-desc">Record each rent payment in Rs. against the right unit and see what is still due.</p>
        </button>

        <button type="button" class="feature-item" aria-pressed="false" data-feature-idx="1" data-focus="Upcoming Tours · Thamel Inspection (10:00)">
          <div class="feature-item-top">
            <span class="feature-num">02</span>
            <span class="feature-tag">Renewal Dates</span>
          </div>
          <h3 class="feature-title">Smart Lease Renewals</h3>
          <p class="feature-desc">Track upcoming lease end dates and renewals for every unit in one calendar.</p>
        </button>

        <button type="button" class="feature-item" aria-pressed="false" data-feature-idx="2" data-focus="Maintenance · 4 open requests">
          <div class="feature-item-top">
            <span class="feature-num">03</span>
            <span class="feature-tag">Work Orders</span>
          </div>
          <h3 class="feature-title">Maintenance Requests</h3>
          <p class="feature-desc">Log repair requests with photos, assign a manager, and follow each work order until it is closed.</p>
        </button>
      </div>

      <!-- Center MacBook Pro with Exact Live V5 Dashboard -->
      <div class="macbook-wrap">
        <div class="macbook-lid">
          <div class="macbook-notch" aria-hidden="true">
            <span class="macbook-cam"></span>
          </div>
          <div class="macbook-screen" id="macbook-screen">
            <div id="v5-features-host" style="position:relative;width:100%;height:100%;"></div>
            <div class="macbook-focus-pill" id="macbook-focus-pill">
              <span class="macbook-focus-dot" aria-hidden="true"></span>
              <span id="macbook-focus-text">Rent Revenue · Rs. 284,500 (+8.3%)</span>
            </div>
          </div>
        </div>
        <div class="macbook-base" aria-hidden="true">
          <div class="macbook-lip"></div>
        </div>
      </div>

      <!-- Right Animated Feature Rail (04–06) -->
      <div class="feature-rail">
        <button type="button" class="feature-item" aria-pressed="false" data-feature-idx="3" data-focus="Portfolio Value · Thamel Residency (Rs. 118.4K/mo)">
          <div class="feature-item-top">
            <span class="feature-num">04</span>
            <span class="feature-tag">Owner Reports</span>
          </div>
          <h3 class="feature-title">Owner Statements</h3>
          <p class="feature-desc">Prepare a monthly statement for each owner with rent received, expenses and balances.</p>
        </button>

        <button type="button" class="feature-item" aria-pressed="false" data-feature-idx="4" data-focus="Unit Occupancy · 142 units (96.4%)">
          <div class="feature-item-top">
            <span class="feature-num">05</span>
            <span class="feature-tag">Occupancy</span>
          </div>
          <h3 class="feature-title">Portfolio Analytics</h3>
          <p class="feature-desc">Spot vacancy trends and overdue rent across residential and mixed-use buildings.</p>
        </button>

        <button type="button" class="feature-item" aria-pressed="false" data-feature-idx="5" data-focus="Owner Ledger · 3 owners">
          <div class="feature-item-top">
            <span class="feature-num">06</span>
            <span class="feature-tag">Role Access</span>
          </div>
          <h3 class="feature-title">Separate Owner Ledgers</h3>
          <p class="feature-desc">Keep each owner ledger separate, with role-based access for managers and staff.</p>
        </button>
      </div>
    </div>

  </section>

  <!-- Section 5: Pricing -->
  <section class="band" id="pricing" aria-label="Subscription pricing">
    @include('public.partials.pricing-cards', ['withHeading' => true])
  </section>

  <!-- Section 6: FAQ -->
  <section class="band" id="faq" aria-label="Frequently asked questions">
    <div class="faq-grid">
      <div class="faq-left">
        <div>
          <p class="band-eyebrow">FAQ</p>
          <h2 class="band-title">Common<br>questions.</h2>
          <p class="band-sub" style="margin-top: calc(16 * var(--u));">
            Answers to common questions about NRN Connect and how it works for properties in Nepal.
          </p>
        </div>

        @include('public.partials.contact-form')
      </div>

      <div class="faq-list">
        @include('public.partials.faq-list')
      </div>
    </div>
  </section>

  <!-- Announcements -->
  <section class="band" id="announcements" aria-label="Announcements">
    <div class="band-head">
      <div>
        <p class="band-eyebrow">Announcements</p>
        <h2 class="band-title">Latest updates<br>from NRN Connect.</h2>
      </div>
      <div class="band-head-right">
        <p class="band-sub">
          Service notices, maintenance windows and new features for owners and tenants.
        </p>
        <a href="{{ route('public.announcements') }}" class="view-all-btn">
          <span>View all announcements</span>
          <span aria-hidden="true">+</span>
        </a>
      </div>
    </div>

    <ul class="mt-10 grid gap-4 md:grid-cols-3">
      @forelse ($announcements as $announcement)
        <li class="rounded-2xl border border-line bg-surface p-6">
          <article>
            <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
              <span class="font-mono uppercase tracking-wider">{{ ucwords(str_replace('_', ' ', $announcement->type)) }}</span>
              @if ($announcement->published_at)
                <time datetime="{{ $announcement->published_at->format('Y-m-d') }}">{{ $announcement->published_at->format('j M Y') }}</time>
              @endif
            </div>
            <h3 class="mt-3 font-tight text-xl font-semibold text-ink">{{ $announcement->title }}</h3>
            <p class="mt-2 text-sm leading-7 text-muted">{{ Str::limit($announcement->body, 140) }}</p>
          </article>
        </li>
      @empty
        <li class="rounded-2xl border border-line bg-soft p-6 text-sm text-muted md:col-span-3">No announcements have been published yet.</li>
      @endforelse
    </ul>
  </section>

    <x-slot:scripts>
        @vite('resources/js/landing.js')
    </x-slot:scripts>
</x-layouts.public>

<?php

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Vite;

uses(RefreshDatabase::class);

function publicSiteUrls(): array
{
    return [
        '/',
        '/about',
        '/features',
        '/pricing',
        '/faqs',
        '/announcements',
        '/contact',
        '/legal/terms',
        '/legal/privacy',
        '/legal/subscription-policy',
        '/legal/cookies',
        '/legal/acceptable-use',
    ];
}

function publicSiteEnquiry(): array
{
    return [
        'name' => 'Asha Gurung',
        'email' => 'asha.enquiry@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Hello, I would like to know more about the plans.',
    ];
}

beforeEach(function () {
    SubscriptionPlan::create([
        'name' => 'Starter Plan',
        'slug' => 'starter',
        'description' => 'For small portfolios.',
        'monthly_price_npr' => 1500,
        'yearly_price_npr' => 15000,
        'max_properties' => 1,
        'max_units' => 25,
        'max_managers' => 1,
        'max_storage_mb' => 500,
        'features' => ['Rent tracking', 'Maintenance requests'],
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    SubscriptionPlan::create([
        'name' => 'Growth Plan',
        'slug' => 'growth',
        'description' => 'For growing portfolios.',
        'monthly_price_npr' => 4500,
        'yearly_price_npr' => 45000,
        'max_properties' => 5,
        'max_units' => null,
        'max_managers' => null,
        'max_storage_mb' => 2000,
        'features' => ['Everything in Starter', 'Inspections'],
        'is_featured' => true,
        'is_active' => true,
        'sort_order' => 2,
    ]);

    SubscriptionPlan::create([
        'name' => 'Retired Plan',
        'slug' => 'retired-plan',
        'description' => 'No longer offered.',
        'monthly_price_npr' => 900,
        'yearly_price_npr' => 9000,
        'max_properties' => 1,
        'max_units' => 10,
        'max_managers' => 1,
        'max_storage_mb' => 100,
        'features' => ['Legacy features'],
        'is_featured' => false,
        'is_active' => false,
        'sort_order' => 3,
    ]);

    Faq::create([
        'category' => 'registration',
        'question' => 'How do I register?',
        'answer' => 'Register with your work email.',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Faq::create([
        'category' => 'subscription',
        'question' => 'How is billing renewed?',
        'answer' => 'Plans renew monthly or yearly.',
        'is_active' => true,
        'sort_order' => 2,
    ]);

    Faq::create([
        'category' => 'rent',
        'question' => 'When is rent due?',
        'answer' => 'Rent is due on the first day of each month.',
        'is_active' => true,
        'sort_order' => 3,
    ]);

    Faq::create([
        'category' => 'general',
        'question' => 'Retired onboarding question',
        'answer' => 'The retired answer mentions zebra.',
        'is_active' => false,
        'sort_order' => 4,
    ]);

    Announcement::create([
        'title' => 'Scheduled maintenance window',
        'body' => 'Services pause for one hour.',
        'type' => 'maintenance',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->subDay(),
        'expires_at' => null,
    ]);

    Announcement::create([
        'title' => 'Expired promotion notice',
        'body' => 'This promotion has ended.',
        'type' => 'general',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->subDays(10),
        'expires_at' => now()->subDay(),
    ]);

    Announcement::create([
        'title' => 'Upcoming launch notice',
        'body' => 'This starts tomorrow.',
        'type' => 'feature',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->addDay(),
        'expires_at' => null,
    ]);

    Announcement::create([
        'title' => 'Owner only billing notice',
        'body' => 'Only owners should see this.',
        'type' => 'policy',
        'audience' => 'owner',
        'is_active' => true,
        'published_at' => now()->subDay(),
        'expires_at' => null,
    ]);

    Announcement::create([
        'title' => 'Withdrawn service notice',
        'body' => 'This notice was withdrawn.',
        'type' => 'service_status',
        'audience' => 'public',
        'is_active' => false,
        'published_at' => now()->subDay(),
        'expires_at' => null,
    ]);
});

test('every public route returns 200 and shows only active records', function () {
    foreach (publicSiteUrls() as $url) {
        $this->get($url)
            ->assertOk()
            ->assertDontSee('Retired Plan')
            ->assertDontSee('Retired onboarding question')
            ->assertDontSee('Expired promotion notice')
            ->assertDontSee('Upcoming launch notice')
            ->assertDontSee('Owner only billing notice')
            ->assertDontSee('Withdrawn service notice');
    }
});

test('database-backed active records are rendered on the public pages', function () {
    $this->get('/')
        ->assertSee('Starter Plan')
        ->assertSee('Growth Plan')
        ->assertSee('Scheduled maintenance window');

    $this->get('/pricing')
        ->assertSee('Starter Plan')
        ->assertSee('How is billing renewed?');

    $this->get('/faqs')
        ->assertSee('How do I register?')
        ->assertSee('When is rent due?');

    $this->get('/announcements')
        ->assertSee('Scheduled maintenance window');
});

test('an unknown legal slug returns 404', function () {
    $this->get('/legal/invalid')->assertNotFound();
});

test('FAQ search returns only active FAQs without internal columns', function () {
    $this->getJson(route('public.faqs.search'))
        ->assertOk()
        ->assertJsonPath('count', 3)
        ->assertJsonMissingPath('data.0.is_active');
});

test('FAQ search filters by query and category', function () {
    $this->getJson(route('public.faqs.search', ['q' => 'rent']))
        ->assertOk()
        ->assertJsonPath('count', 1)
        ->assertJsonPath('data.0.question', 'When is rent due?');

    $this->getJson(route('public.faqs.search', ['category' => 'subscription']))
        ->assertOk()
        ->assertJsonPath('count', 1)
        ->assertJsonPath('data.0.question', 'How is billing renewed?');
});

test('FAQ search never returns an inactive FAQ even when its answer matches', function () {
    $this->getJson(route('public.faqs.search', ['q' => 'zebra']))
        ->assertOk()
        ->assertJsonPath('count', 0);
});

test('FAQ search rejects an unknown category and an over-long query with 422', function () {
    $this->getJson(route('public.faqs.search', ['category' => 'bogus']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['category']);

    $this->getJson(route('public.faqs.search', ['q' => str_repeat('a', 101)]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['q']);
});

test('contact submission with invalid data returns 422 JSON with field errors', function () {
    $this->postJson(route('public.contact.store'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'category', 'subject', 'message']);
});

test('contact submission with invalid data redirects back with errors', function () {
    $this->post(route('public.contact.store'), [])
        ->assertRedirect()
        ->assertSessionHasErrors(['name', 'email', 'category', 'subject', 'message']);
});

test('contact submission as JSON creates a ticket and returns its SUP reference code', function () {
    $enquiry = publicSiteEnquiry();

    $response = $this->postJson(route('public.contact.store'), $enquiry)
        ->assertCreated()
        ->assertJsonStructure(['reference_code', 'message']);

    $code = $response->json('reference_code');

    expect($code)->toMatch('/^SUP-\d{8}-[A-Z0-9]{8}$/');

    $this->assertDatabaseHas('support_tickets', [
        'reference_code' => $code,
        'email' => $enquiry['email'],
        'status' => 'open',
    ]);
});

test('contact submission as a standard POST creates a ticket and redirects with success', function () {
    $enquiry = publicSiteEnquiry();

    $this->post(route('public.contact.store'), $enquiry)
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(SupportTicket::count())->toBe(1);

    $this->assertDatabaseHas('support_tickets', ['email' => $enquiry['email']]);
});

test('contact submission succeeds when the redis cache store is unreachable', function () {
    config([
        'cache.default' => 'redis',
        'database.redis.cache.url' => null,
        'database.redis.cache.host' => '127.0.0.1',
        'database.redis.cache.port' => 1,
    ]);

    Cache::forgetDriver('redis');

    $this->postJson(route('public.contact.store'), publicSiteEnquiry())
        ->assertCreated()
        ->assertJsonStructure(['reference_code', 'message']);

    expect(SupportTicket::count())->toBe(1);
});

test('contact submission is throttled after ten requests in one minute', function () {
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $this->postJson(route('public.contact.store'), publicSiteEnquiry())->assertCreated();
    }

    $this->postJson(route('public.contact.store'), publicSiteEnquiry())->assertStatus(429);

    expect(SupportTicket::count())->toBe(10);
});

test('no user email address appears on any public page', function () {
    $user = User::create([
        'name' => 'Private Owner',
        'email' => 'private.owner@example.test',
        'password' => Hash::make('password'),
    ]);

    foreach (publicSiteUrls() as $url) {
        $this->get($url)
            ->assertOk()
            ->assertDontSee($user->email);
    }
});

test('no public page contains the retired brand name', function () {
    $needle = 'key'.'stone';

    foreach (publicSiteUrls() as $url) {
        $response = $this->get($url)->assertOk();

        expect(stripos($response->getContent(), $needle))->toBeFalse();
    }
});

test('the home page carries its built styles in the head and requests no render-blocking stylesheet', function () {
    $html = $this->get('/')->assertOk()->getContent();
    $head = strstr($html, '</head>', true);

    preg_match('/<style>(.*?)<\/style>/s', preg_replace('/<noscript>.*?<\/noscript>/s', '', $head), $style);

    expect($style[1] ?? '')->toContain('.site-header', '.sr-only', 'html.lenis')
        ->and($html)->not->toMatch('/<link[^>]+(rel="stylesheet"|as="style")/');
});

test('the other public pages link their built stylesheets in the head instead of inlining them', function () {
    foreach (array_diff(publicSiteUrls(), ['/']) as $url) {
        $html = $this->get($url)->assertOk()->getContent();
        $head = preg_replace('/<noscript>.*?<\/noscript>/s', '', strstr($html, '</head>', true));

        expect($head)->toContain('<link rel="stylesheet" href="'.Vite::asset('resources/css/app.css').'"')
            ->and($head)->toContain('<link rel="stylesheet" href="'.Vite::asset('resources/css/landing.css').'"')
            ->and($head)->not->toContain('<style>');
    }
});

test('the other public pages preload their above-the-fold fonts and the home page preloads none', function () {
    $preload = fn (string $font) => '<link rel="preload" as="font" type="font/woff2" crossorigin href="'.Vite::asset('node_modules/@fontsource/'.$font.'.woff2').'">';
    $boldHeadingPages = array_map(fn (string $route) => parse_url(route($route), PHP_URL_PATH), ['public.pricing', 'public.about', 'public.features']);

    foreach (array_diff(publicSiteUrls(), ['/']) as $url) {
        $html = $this->get($url)->assertOk()->getContent();

        expect($html)->toContain($preload('inter/files/inter-latin-400-normal'))
            ->and($html)->toContain($preload('kaushan-script/files/kaushan-script-latin-400-normal'))
            ->and(str_contains($html, $preload('inter-tight/files/inter-tight-latin-700-normal')))
            ->toBe(in_array(parse_url($url, PHP_URL_PATH), $boldHeadingPages, true), $url);
    }

    expect($this->get('/')->assertOk()->getContent())->not->toContain('as="font"');
});

test('the home hero subtitle has no entrance animation while the headline and button keep theirs', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    expect($css)->not->toMatch('/\.hero-sub\s*\{[^}]*animation/')
        ->and($css)->toMatch('/\.hero-line-inner\s*\{\s*animation: hero-line-rise/')
        ->and($css)->toMatch('/\.hero-cta\s*\{\s*animation: hero-fade-up/');
});

test('home page renders the hero canvas and loads only self-hosted scripts and styles', function () {
    $html = $this->get('/')
        ->assertOk()
        ->assertSee('id="hero-canvas"', false)
        ->getContent();

    expect($html)->not->toContain('importmap')
        ->and($html)->toContain('type="module"');

    $cdnHosts = [
        'unpkg.com',
        'esm.sh',
        'cdnjs.cloudflare.com',
        'cdn.jsdelivr.net',
        'fonts.googleapis.com',
        'fonts.gstatic.com',
    ];

    foreach ($cdnHosts as $host) {
        expect($html)->not->toContain($host);
    }
});

test('home pricing renders one price card per active plan from the database', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match_all('/class="price-card[\s"]/', $html))->toBe(2)
        ->and($html)->toContain('Starter Plan')
        ->and($html)->toContain('Growth Plan')
        ->and($html)->not->toContain('Retired Plan');
});

test('home FAQ renders each active question as a details faq-item', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match_all('/<details class="faq-item"/', $html))->toBe(3)
        ->and($html)->toContain('How do I register?')
        ->and($html)->not->toContain('Retired onboarding question');
});

test('home page has exactly one contact form posting to the contact store route', function () {
    $html = $this->get('/')->assertOk()->getContent();

    $action = preg_quote(route('public.contact.store'), '/');

    expect(substr_count($html, 'data-contact-form'))->toBe(1)
        ->and(preg_match('/<form[^>]*data-contact-form[^>]*action="'.$action.'"/', $html))->toBe(1);
});

test('home page renders the announcements section with active public notices only', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('id="announcements"', false)
        ->assertSee('Scheduled maintenance window')
        ->assertDontSee('Owner only billing notice');
});

test('home page renders the ticker pause control, footer and legal column', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('id="ticker-pause"', false)
        ->assertDontSee('Website online')
        ->assertSee('Legal');
});

test('the three landing images exist, are under 120 KB, and the home page renders them with dimensions and lazy loading', function () {
    $html = $this->get('/')->assertOk()->getContent();

    foreach ([1, 2, 3] as $index) {
        $path = public_path("images/landing-{$index}.webp");
        $src = asset("images/landing-{$index}.webp");

        expect(file_exists($path))->toBeTrue()
            ->and(filesize($path))->toBeLessThan(120 * 1024)
            ->and(preg_match('/<img[^>]*src="'.preg_quote($src, '/').'"[^>]*>/', $html, $tag))->toBe(1)
            ->and($tag[0])->toContain('width="')
            ->and($tag[0])->toContain('height="')
            ->and($tag[0])->toContain('loading="lazy"');
    }
});

test('home page shows no dollar amounts', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match('/\$\d/', $html))->toBe(0);
});

test('a non-JS invalid contact submission redirects back and renders the email field error', function () {
    $this->from(route('public.contact'))
        ->followingRedirects()
        ->post(route('public.contact.store'), [
            'name' => 'Asha Gurung',
            'email' => 'not-an-email',
            'category' => 'general',
            'subject' => 'Question about plans',
            'message' => 'Hello, I would like to know more about the plans.',
        ])
        ->assertOk()
        ->assertSee('class="field-error"', false)
        ->assertSee('id="contact-email-error"', false);
});

test('the sitemap is XML and lists every public page including the legal pages', function () {
    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('application/xml')
        ->and($response->getContent())->toContain('<urlset')
        ->and(substr_count($response->getContent(), '<loc>'))->toBe(count(publicSiteUrls()));

    $response
        ->assertSee(route('home'), false)
        ->assertSee(route('public.pricing'), false)
        ->assertSee(route('public.announcements'), false)
        ->assertSee(route('public.legal', 'terms'), false)
        ->assertSee(route('public.legal', 'acceptable-use'), false)
        ->assertDontSee('/legal/invalid');
});

test('the pricing page sets its own description, Open Graph tags and a canonical URL without the query string', function () {
    $html = $this->get('/pricing?utm_source=test')->assertOk()->getContent();

    expect($html)->toContain('<meta name="description" content="Compare NRN Connect subscription plans')
        ->and($html)->toContain('<meta property="og:title" content=')
        ->and($html)->toContain('<meta property="og:type" content="website">')
        ->and($html)->toContain('<meta property="og:url" content="'.route('public.pricing').'">')
        ->and($html)->toContain('<link rel="canonical" href="'.route('public.pricing').'">')
        ->and($html)->not->toContain('utm_source');
});

test('the home page sets its canonical URL and a default description that differs from the pricing page', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toContain('<meta name="description" content="')
        ->and($html)->toContain('<meta property="og:description" content="')
        ->and($html)->toContain('<link rel="canonical" href="'.route('home').'">')
        ->and($html)->not->toContain('Compare NRN Connect subscription plans');
});

test('a changed plan name is served on the next pricing request, and a deleted plan disappears', function () {
    $this->get('/pricing')->assertSee('Starter Plan');
    expect(Cache::has(SubscriptionPlan::PUBLIC_CACHE_KEY))->toBeTrue();

    SubscriptionPlan::whereSlug('starter')->firstOrFail()->update(['name' => 'Starter Renamed']);

    $this->get('/pricing')->assertSee('Starter Renamed')->assertDontSee('Starter Plan');

    SubscriptionPlan::whereSlug('growth')->firstOrFail()->delete();

    $this->get('/pricing')->assertDontSee('Growth Plan');
    $this->get('/')->assertDontSee('Growth Plan');
});

test('a changed FAQ is served on the next request, and a deleted FAQ disappears', function () {
    $this->get('/faqs')->assertSee('When is rent due?');
    expect(Cache::has(Faq::PUBLIC_CACHE_KEY))->toBeTrue();

    Faq::whereQuestion('When is rent due?')->firstOrFail()->update(['question' => 'When is rent collected?']);

    $this->get('/faqs')->assertSee('When is rent collected?')->assertDontSee('When is rent due?');

    Faq::whereQuestion('When is rent collected?')->firstOrFail()->delete();

    $this->get('/faqs')->assertDontSee('When is rent collected?');
    $this->get('/')->assertDontSee('When is rent collected?');
});

test('a changed or deleted announcement is served on the next request', function () {
    $this->get('/announcements')->assertSee('Scheduled maintenance window');

    Announcement::whereTitle('Scheduled maintenance window')->firstOrFail()->update(['title' => 'Maintenance moved to Sunday']);

    $this->get('/announcements')->assertSee('Maintenance moved to Sunday')->assertDontSee('Scheduled maintenance window');

    Announcement::whereTitle('Maintenance moved to Sunday')->firstOrFail()->delete();

    $this->get('/announcements')->assertDontSee('Maintenance moved to Sunday');
    $this->get('/')->assertDontSee('Maintenance moved to Sunday');
});

test('an announcement that expires after it was cached drops off the page without any invalidation', function () {
    Announcement::create([
        'title' => 'Short service notice',
        'body' => 'Briefly unavailable.',
        'type' => 'service_status',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->subMinute(),
        'expires_at' => now()->addMinutes(3),
    ]);

    $this->get('/announcements')->assertSee('Short service notice');

    $this->travel(5)->minutes();

    $this->get('/announcements')->assertOk()->assertDontSee('Short service notice');
});

test('an announcement scheduled after it was cached appears once its start time passes', function () {
    Announcement::create([
        'title' => 'Future service notice',
        'body' => 'Starts soon.',
        'type' => 'feature',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->addMinutes(3),
        'expires_at' => null,
    ]);

    $this->get('/announcements')->assertDontSee('Future service notice');

    $this->travel(5)->minutes();

    $this->get('/announcements')->assertSee('Future service notice');
});

test('the announcements page shows ten notices per page', function () {
    for ($index = 1; $index <= 10; $index++) {
        Announcement::create([
            'title' => "Notice number {$index}",
            'body' => 'Paged notice.',
            'type' => 'general',
            'audience' => 'public',
            'is_active' => true,
            'published_at' => now()->subHours($index),
            'expires_at' => null,
        ]);
    }

    $this->get('/announcements')
        ->assertOk()
        ->assertSee('Notice number 1');

    expect(substr_count($this->get('/announcements')->getContent(), '<article>'))->toBe(10);

    $this->get('/announcements?page=2')
        ->assertOk()
        ->assertSee('Scheduled maintenance window')
        ->assertDontSee('Notice number 1');
});

test('a legal page returns its slug, title, summary and sections as JSON', function () {
    $this->getJson('/legal/privacy')
        ->assertOk()
        ->assertJsonPath('slug', 'privacy')
        ->assertJsonPath('title', 'Privacy Policy')
        ->assertJsonStructure(['slug', 'title', 'summary', 'sections' => [['heading', 'body']]]);
});

test('an unknown legal slug returns 404 for JSON requests too', function () {
    $this->getJson('/legal/invalid')->assertNotFound();
});

test('FAQ JSON-LD cannot close its script tag through a question', function () {
    Faq::create([
        'category' => 'general',
        'question' => 'Can I paste </script><b>x</b> here?',
        'answer' => 'Yes, the answer is escaped too.',
        'is_active' => true,
        'sort_order' => 5,
    ]);

    $html = $this->get('/faqs')->assertOk()->getContent();

    expect($html)->toContain('application/ld+json')
        ->and($html)->toContain('\u003C\/script\u003E')
        ->and($html)->not->toContain('</script><b>x</b>');
});

test('the FAQ page sets a meta description and a canonical URL', function () {
    $html = $this->get('/faqs')->assertOk()->getContent();

    expect($html)->toContain('<meta name="description" content="')
        ->and($html)->toContain('<link rel="canonical" href="'.route('public.faqs').'">');
});

function renderPricingCardsAt(int $units): string
{
    $plans = SubscriptionPlan::query()->where('is_active', true)->orderBy('sort_order')->get();

    return view('public.partials.pricing-cards', ['plans' => $plans, 'initialUnits' => $units])->render();
}

test('the application layout loads no third-party fonts', function () {
    $html = Blade::render('<x-layouts.app>Content</x-layouts.app>');

    expect($html)->not->toContain('fonts.googleapis.com')
        ->and($html)->not->toContain('fonts.gstatic.com');
});

test('the pricing slider runs from 1 to 200 units in steps of 1 and starts at 15', function () {
    $this->get('/pricing')
        ->assertOk()
        ->assertSee('min="1" max="200" step="1" value="15"', false);
});

test('the pricing page lists each limit once and leaves out only feature lines that repeat a limit', function () {
    SubscriptionPlan::where('slug', 'starter')->update(['features' => ['  UNITS: 25. ', 'Up to five units', 'Rent tracking']]);

    $html = renderPricingCardsAt(15);

    expect(substr_count($html, 'Units: 25'))->toBe(1)
        ->and($html)->not->toContain('UNITS: 25.')
        ->and($html)->toContain('Up to five units')
        ->and($html)->toContain('Rent tracking');
});

test('at the default 15 units the first covering plan in list order is the only recommended one', function () {
    $html = renderPricingCardsAt(15);

    expect(substr_count($html, 'data-plan-badge>Recommended'))->toBe(1)
        ->and(substr_count($html, 'data-plan-badge hidden>Recommended'))->toBe(1)
        ->and($html)->not->toContain('price-card price-card--over')
        ->and($html)->toContain('data-plan-estimate>~Rs. 100 / unit')
        ->and($html)->toContain('data-plan-estimate>~Rs. 300 / unit');
});

test('a limited plan below the unit count is muted and points to the next plan', function () {
    $html = renderPricingCardsAt(26);

    expect($html)->toContain('class="price-card price-card--over" data-plan data-plan-name="Starter Plan"')
        ->and($html)->toContain('data-plan-estimate>Up to 25 units — upgrade to Growth Plan<')
        ->and(substr_count($html, 'price-card--over'))->toBe(1)
        ->and(substr_count($html, 'data-plan-badge>Recommended'))->toBe(1)
        ->and($html)->toContain('data-plan-name="Growth Plan" data-max-units=""');
});

test('the recommendation and upgrade name the first plan in list order that covers the units, not the smallest', function () {
    SubscriptionPlan::whereSlug('growth')->firstOrFail()->forceFill(['sort_order' => 0])->save();

    $html = renderPricingCardsAt(15);

    expect($html)->toMatch('/data-plan-name="Growth Plan"(?:(?!<\/article>).)*?data-plan-badge>Recommended/s')
        ->and(substr_count($html, 'data-plan-badge>Recommended'))->toBe(1)
        ->and(substr_count($html, 'data-plan-badge hidden>Recommended'))->toBe(1);

    $overHtml = renderPricingCardsAt(26);

    expect($overHtml)->toContain('data-plan-estimate>Up to 25 units — upgrade to Growth Plan<')
        ->and(substr_count($overHtml, 'data-plan-badge>Recommended'))->toBe(1);
});

test('no plan is recommended or named as an upgrade when no plan covers the units', function () {
    SubscriptionPlan::whereSlug('growth')->firstOrFail()->forceFill(['max_units' => 50])->save();

    $html = renderPricingCardsAt(60);

    expect(substr_count($html, 'data-plan-badge>Recommended'))->toBe(0)
        ->and(substr_count($html, 'data-plan-badge hidden>Recommended'))->toBe(2)
        ->and($html)->not->toContain('upgrade to')
        ->and(substr_count($html, 'data-plan-estimate>Up to '))->toBe(2);
});

function applyGrowthPerUnitPricing(): void
{
    SubscriptionPlan::whereSlug('growth')->firstOrFail()->forceFill([
        'monthly_price_npr' => 7500,
        'yearly_price_npr' => 75000,
        'included_units' => 25,
        'extra_unit_monthly_price_npr' => 75,
        'extra_unit_yearly_price_npr' => 750,
    ])->save();
}

test('the per-unit plan keeps its base price up to the included units and adds the extra unit rate above', function (int $units, string $monthly, string $yearly, string $perUnit) {
    applyGrowthPerUnitPricing();

    $html = renderPricingCardsAt($units);

    expect($html)->toContain('data-monthly="'.$monthly.'" data-yearly="'.$yearly.'"')
        ->and($html)->toContain('data-plan-estimate>~Rs. '.$perUnit.' / unit<');
})->with([
    '25 units' => [25, 'Rs. 7,500', 'Rs. 75,000', '300'],
    '26 units' => [26, 'Rs. 7,575', 'Rs. 75,750', '291'],
    '200 units' => [200, 'Rs. 20,625', 'Rs. 206,250', '103'],
]);

test('the per-unit extension line is hidden up to the included units and shown above', function () {
    applyGrowthPerUnitPricing();

    expect(renderPricingCardsAt(25))->toContain('data-plan-extended hidden>')
        ->and(renderPricingCardsAt(26))->not->toContain('data-plan-extended hidden>')
        ->and(renderPricingCardsAt(26))->toContain('Estimated for 26 units · base Rs. 7,500');
});

test('a per-unit plan card names its included units and extra unit rates', function () {
    applyGrowthPerUnitPricing();

    $html = renderPricingCardsAt(15);

    expect($html)->toContain('25 units included, then Rs. 75 per extra unit per month')
        ->and($html)->toContain('data-yearly="25 units included, then Rs. 750 per extra unit per year"')
        ->and($html)->toContain('No unit limit, 25 included')
        ->and($html)->not->toContain('Units: Unlimited');
});

test('a changed extra unit rate is shown on the next pricing request', function () {
    applyGrowthPerUnitPricing();

    $this->get('/pricing')->assertSee('then Rs. 75 per extra unit per month');

    SubscriptionPlan::whereSlug('growth')->firstOrFail()->forceFill(['extra_unit_monthly_price_npr' => 80])->save();

    $this->get('/pricing')->assertSee('then Rs. 80 per extra unit per month');
});

test('a limited plan names the first plan that covers the entered units as its upgrade', function () {
    SubscriptionPlan::create([
        'name' => 'Middle Plan',
        'slug' => 'middle',
        'description' => 'For medium portfolios.',
        'monthly_price_npr' => 2500,
        'yearly_price_npr' => 25000,
        'max_properties' => 2,
        'max_units' => 28,
        'max_managers' => 1,
        'max_storage_mb' => 1000,
        'features' => ['Rent tracking'],
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 2,
    ]);

    SubscriptionPlan::whereSlug('growth')->firstOrFail()->forceFill(['sort_order' => 3])->save();

    $html = renderPricingCardsAt(30);

    expect($html)->toContain('data-plan-estimate>Up to 25 units — upgrade to Growth Plan<')
        ->and($html)->toContain('data-plan-estimate>Up to 28 units — upgrade to Growth Plan<');
});

test('an empty support phone setting hides the phone link on the contact and about pages', function () {
    SystemSetting::setValue('support_email', 'help@example.test');
    SystemSetting::setValue('support_phone', '');

    foreach (['/contact', '/about'] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('help@example.test')
            ->assertDontSee('tel:');
    }
});

test('the pricing comparison table shows a per-unit plan with no unit limit and its included units', function () {
    applyGrowthPerUnitPricing();

    $this->get('/pricing')->assertOk()->assertSee('No unit limit, 25 included');
});

function publicSiteFieldTag(string $html, string $field): string
{
    preg_match('/<(?:input|select|textarea)\b[^>]*\sname="'.$field.'"[^>]*>/', $html, $match);

    return $match[0] ?? '';
}

test('the FAQ page outputs FAQPage JSON-LD with a literal @context key', function () {
    $html = $this->get('/faqs')->assertOk()->getContent();

    expect($html)->toContain('application/ld+json')
        ->and($html)->toContain('"@context"')
        ->and($html)->toContain('FAQPage');
});

test('a contact form post with array input redirects and the redirect target renders', function () {
    $response = $this->post(route('public.contact.store'), [
        'name' => ['x'],
        'email' => 'asha.enquiry@example.test',
        'category' => ['x'],
        'subject' => ['x'],
        'message' => ['x'],
    ])->assertRedirect();

    $this->get($response->headers->get('Location'))->assertOk();
});

test('the contact page marks prefilled category and subject as server values but not the name field', function () {
    $html = $this->get(route('public.contact', ['category' => 'general', 'subject' => 'Question about plans']))
        ->assertOk()
        ->getContent();

    expect(publicSiteFieldTag($html, 'category'))->not->toBe('')
        ->and(publicSiteFieldTag($html, 'category'))->toContain('data-server-value')
        ->and(publicSiteFieldTag($html, 'subject'))->not->toBe('')
        ->and(publicSiteFieldTag($html, 'subject'))->toContain('data-server-value')
        ->and(publicSiteFieldTag($html, 'name'))->not->toBe('')
        ->and(publicSiteFieldTag($html, 'name'))->not->toContain('data-server-value');
});

test('the contact page after a failed validation marks every field with a server value', function () {
    $html = $this->from(route('public.contact'))
        ->followingRedirects()
        ->post(route('public.contact.store'), ['email' => 'not-an-email'])
        ->assertOk()
        ->getContent();

    foreach (['name', 'email', 'category', 'subject', 'message'] as $field) {
        expect(publicSiteFieldTag($html, $field))->not->toBe('')
            ->and(publicSiteFieldTag($html, $field))->toContain('data-server-value');
    }
});

test('a plain GET of the contact page has no server values', function () {
    $this->get(route('public.contact'))
        ->assertOk()
        ->assertDontSee('data-server-value', false);
});

test('the header menu is a native details disclosure with no focus fallback or scripted state attributes', function () {
    foreach (publicSiteUrls() as $url) {
        $html = $this->get($url)->assertOk()->getContent();

        // One needle per negated assertion: with several, `not` only fails when all of them are present.
        expect($html)->not->toContain('role="menu"')
            ->and($html)->not->toContain('role="menuitem"')
            ->and($html)->not->toContain('aria-controls="nav-menu"')
            ->and($html)->not->toContain('.header-left-wrap:focus-within #nav-menu')
            ->and($html)->not->toMatch('/<noscript><style>[^<]*header-left-wrap/')
            ->and($html)->toMatch('/<details class="more-menu" id="more-menu">\s*<summary class="more-btn"[^>]*aria-label="[^"]+"[^>]*>.*?<\/summary>\s*<div class="nav-menu" id="nav-menu">/s')
            ->and(substr_count($html, 'id="nav-menu"'))->toBe(1);

        preg_match('/<summary class="more-btn"[^>]*>/', $html, $summary);

        expect($summary[0])->not->toContain('aria-expanded');
    }
});

test('the home page has exactly one main landmark', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match_all('/<main[\s>]/', $html))->toBe(1)
        ->and($html)->toContain('<div class="v5-content v5-views">');
});

test('the hero scene falls back to the main thread on a fresh canvas when the worker fails', function () {
    $js = file_get_contents(resource_path('js/landing.js'));

    expect($js)->toContain('worker.terminate()', 'canvas.cloneNode(false)', 'canvas.replaceWith(fresh)')
        ->and($js)->toMatch('/worker\.onerror = [^\n]*fallBack/')
        ->and($js)->toMatch("/data\.type === 'error'[^\n]*fallBack/");
});

test('a synchronous worker start failure takes the same fallback, once', function () {
    $js = file_get_contents(resource_path('js/landing.js'));

    expect($js)->toMatch('/try \{\s*worker = new Worker\(.*?transferControlToOffscreen\(\);.*?type: \'init\'.*?\} catch \(err\) \{\s*fallBack\(err\);/s')
        ->and($js)->toMatch('/if \(fellBack\) return;\s*fellBack = true;/')
        ->and($js)->toContain('if (worker) worker.terminate();');
});

test('the hero scene stops collecting updates when the main thread scene fails too', function () {
    $js = file_get_contents(resource_path('js/landing.js'));

    expect($js)->toMatch('/startOnMainThread\(\)\.catch\(err => \{\s*stopScene\(\);/')
        ->and($js)->toMatch('/function stopScene\(\) \{\s*listeners\.abort\(\);\s*observers\.forEach\(observer => observer\.disconnect\(\)\);\s*handle = \(\) => \{\};\s*pending\.length = 0;/')
        ->and($js)->toContain('{ passive: true, signal }')
        ->and($js)->toContain("window.addEventListener('resize', sendSize, { signal })")
        ->and($js)->toContain("document.addEventListener('visibilitychange', sendVisibility, { signal })")
        ->and(substr_count($js, 'observers.push('))->toBe(3);
});

test('the hero scene is the same under automation and drops the camera in unless motion is reduced', function () {
    $scripts = file_get_contents(resource_path('js/landing.js')).file_get_contents(resource_path('js/hero-worker.js'));

    expect($scripts)->not->toContain('webdriver')
        ->and($scripts)->not->toContain('isAutomated')
        ->and($scripts)->not->toContain('automated:')
        ->and($scripts)->toContain('const startCamY = reducedMotion ? 0 : -4;')
        ->and($scripts)->toContain('cameraRig.position.set(0, startCamY, 10);')
        ->and($scripts)->toContain('tl.to(cameraRig.position, { y: 0 }, 0);')
        ->and($scripts)->not->toContain('for (let i = 0; i < 30; i++) world.step();');
});

test('the hero canvas reaches the page top so the entrance is not cut at a box edge', function () {
    $css = file_get_contents(resource_path('css/landing.css'));
    $js = file_get_contents(resource_path('js/landing.js'));

    preg_match('/^#hero-canvas\s*\{[^}]*\}/m', $css, $canvas);

    expect($canvas[0] ?? '')->toContain('top: 0;', '--hero-canvas-head: var(--hero-canvas-top);', 'height: calc(var(--hero-canvas-head) + var(--hero-canvas-h) * 1.5);')
        ->and($css)->toContain('@property --hero-canvas-head')
        ->and($css)->toMatch('/#hero-canvas\s*\{\s*--hero-canvas-head: 76px;\s*\}/')
        ->and($js)->toContain("getPropertyValue('--hero-canvas-head')");
});

test('the hero charms are walled inside the canvas sides', function () {
    $js = file_get_contents(resource_path('js/hero-worker.js'));

    expect($js)->toContain('function placeWalls()')
        ->and($js)->toMatch('/ColliderDesc\.cuboid\(WALL_HALF, 20, 20\)\.setCollisionGroups\(grp\(G_TAGS, G_TAGS\)\)/');
});

test('subpage sections paint at once without an entrance fade', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    preg_match_all('/\.public-page > section\s*\{[^}]*\}/', $css, $rules);

    expect($rules[0])->not->toBeEmpty()
        ->and(implode("\n", $rules[0]))->not->toContain('animation');
});

test('the right header pill is tightened for phones narrower than 390px so the menu button stays inside', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    expect($css)->toMatch('/@media \(max-width: 389px\) \{\s*\.header-pill--right\s*\{\s*padding-left: 8px;\s*gap: 6px;\s*\}\s*\}/');
});

test('the landing script has no feature auto-advance timer and the landing stylesheet sets the hero height and keyframes', function () {
    $js = file_get_contents(base_path('resources/js/landing.js'));
    $css = file_get_contents(base_path('resources/css/landing.css'));

    expect($js)->not->toContain('featureTimer')
        ->and($css)->toContain('min-height: min(100svh, 860px)')
        ->and($css)->toContain('@keyframes');
});

test('the home dashboard preview has four pill tab buttons that carry aria-pressed and aria-controls', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match_all('/<button type="button" class="v5-pill-tab[^"]*" aria-pressed="(true|false)" aria-controls="v5-panel-[a-z]+"/', $html))->toBe(4)
        ->and(preg_match_all('/<button type="button" class="v5-pill-tab is-active" aria-pressed="true"/', $html))->toBe(1);
});

test('the home dashboard preview has the three static panels next to the overview panel', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match_all('/<div class="v5-panel v5-panel-static" id="v5-panel-(properties|tenants|reports)"/', $html))->toBe(3)
        ->and($html)->toContain('id="v5-panel-overview"');
});

test('the home dashboard preview embed is not inert while its sidebar and topbar controls stay inert', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<div[^>]*\sid="v5-embed"[^>]*>/', $html, $embed);

    expect($embed[0] ?? '')->toContain('id="v5-embed"')
        ->and($embed[0] ?? '')->not->toContain('inert')
        ->and($html)->toContain('<aside class="v5-aside" inert>')
        ->and($html)->toContain('<div class="v5-topbar-r" inert>');
});

test('the preview search box and new property button are decoration and not controls', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<div class="v5-content v5-views">.*?<!-- ROW 1/s', $html, $greeting);
    $greeting = $greeting[0] ?? '';
    preg_match('/<div class="v5-embed".*?<div class="hero-mac-base"/s', $html, $preview);
    $preview = $preview[0] ?? '';

    expect($preview)->toContain('class="v5-search-wrap"')
        ->and($preview)->not->toContain('tabindex="-1"')
        ->and($greeting)->toContain('class="v5-search-wrap" aria-hidden="true"')
        ->and($greeting)->toContain('<span class="v5-search-input">')
        ->and($greeting)->toContain('<span class="v5-new-btn" aria-hidden="true">')
        ->and(preg_match('/<(input|button|label|a|select|textarea)\b|tabindex|aria-label/', $greeting))->toBe(0);
});

test('the hero text sits at the design side offsets', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    preg_match('/^\.hero-content\s*\{[^}]*\}/m', $css, $hero);

    expect($hero[0] ?? '')->toContain('padding: calc(var(--hero-canvas-top) + var(--hero-canvas-h) + var(--hero-gap)) calc(90 * var(--u)) clamp(40px, 6vh, 64px);')
        ->and($hero[0] ?? '')->not->toContain('1280px');
});

test('subpage headers keep the 1280px cap that matches their content while the home header does not', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    preg_match('/^\.site-header\.site-header--page\s*\{[^}]*\}/m', $css, $capped);

    expect($capped[0] ?? '')->toContain('padding-inline: max(var(--g), calc((100% - 1280px) / 2));')
        ->and($this->get('/')->assertOk()->getContent())->toContain('<header class="site-header" id="site-header">')
        ->and($this->get('/about')->assertOk()->getContent())->toContain('<header class="site-header site-header--page" id="site-header">')
        ->and($this->get('/pricing')->assertOk()->getContent())->toContain('<header class="site-header site-header--page" id="site-header">');
});

test('the decorative new property sample stays unfilled and unpadded like the preview buttons', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    preg_match('/^\.v5-new-btn\s*\{[^}]*\}/m', $css, $sample);

    expect($sample[0] ?? '')->toContain('text-align: center;')
        ->and($sample[0] ?? '')->toContain('cursor: pointer;')
        ->and($sample[0] ?? '')->not->toMatch('/\b(background|padding|color|border)\s*:/');
});

test('the header uses the design side offsets without a width cap and keeps the gutter on small screens', function () {
    $css = file_get_contents(resource_path('css/landing.css'));

    preg_match('/^\.site-header\s*\{[^}]*\}/m', $css, $header);
    preg_match('/^@media \(max-width: 820px\) \{.*?\.site-header\s*(\{[^}]*\})/ms', $css, $small);

    expect($header[0] ?? '')->toContain('padding-inline: calc(90 * var(--u));')
        ->and($header[0] ?? '')->not->toContain('1280px')
        ->and($small[1] ?? '')->toContain('padding-inline: var(--g);')
        ->and($css)->toContain('@media (min-width: 821px) and (max-width: 899px)');
});

test('no view or stylesheet removes the focus outline', function () {
    $offenders = [];

    foreach ([...File::allFiles(resource_path('views')), ...File::allFiles(resource_path('css'))] as $file) {
        if (preg_match('/outline(-width|-style)?\s*:\s*(none|0|transparent)\b|outline-(none|hidden|0)\b/', $file->getContents())) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    expect($offenders)->toBe([]);
});

test('the home dashboard preview has a full-size view row with four buttons, hidden until the scaled tabs are too small', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<div[^>]*\sid="v5-view-row"[^>]*>/', $html, $row);

    expect(substr_count($html, 'id="v5-view-row"'))->toBe(1)
        ->and($row[0] ?? '')->toContain('hidden')
        ->and(preg_match_all('/<button type="button" class="v5-view-btn[^"]*" aria-pressed="(true|false)" aria-controls="v5-panel-[a-z]+">(Dashboard|Properties|Tenants|Reports)<\/button>/', $html))->toBe(4);
});

test('every icon name used in views and scripts is listed for the icon font subset', function () {
    preg_match('/\* icons:(.*?)\*\//s', file_get_contents(resource_path('css/app.css')), $block);
    $listed = preg_split('/[\s*]+/', $block[1] ?? '', -1, PREG_SPLIT_NO_EMPTY);

    $used = [];

    foreach ([...File::allFiles(resource_path('views')), ...File::allFiles(resource_path('js'))] as $file) {
        $source = $file->getContents();

        // Names set at runtime: icon variables, properties, data attributes and icon span text, including both arms of a choice.
        preg_match_all('/\b\w*icon\w*(?:\.textContent|\.innerText)?\s*(?:=|:|\?\?|\|\|)\s*[\'"`]([a-z0-9_]+)[\'"`]/i', $source, $runtime);
        preg_match_all('/\b\w*icon\w*(?:\.textContent|\.innerText)?\s*=[^;\n]*\?\s*[\'"`]([a-z0-9_]+)[\'"`]\s*:\s*[\'"`]([a-z0-9_]+)[\'"`]/i', $source, $either);

        // Literal names inside icon spans, then names chosen at runtime (alert styles and sidebar rows).
        preg_match_all('/material-symbols-outlined[^"]*"(?:[^>"]|"[^"]*")*>\s*([a-z0-9_]+)\s*</', $source, $literal);
        preg_match_all("/'icon' => '([a-z0-9_]+)'/", $source, $styled);
        preg_match_all("/\['[a-z]+\.?[a-z]*', '[^']+', '([a-z0-9_]+)', '(?:count|alert)'\]/", $source, $sidebar);

        array_push($used, ...$literal[1], ...$styled[1], ...$sidebar[1], ...$runtime[1], ...$either[1], ...$either[2]);
    }

    expect($used)->toContain('dashboard', 'check_circle', 'folder_open')
        ->and(array_values(array_diff(array_unique($used), $listed)))->toBe([]);
});

test('the header menu lists each destination once and marks the navbar duplicates for hiding', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<nav class="header-nav"[^>]*>(.*?)<\/nav>/s', $html, $nav);
    preg_match('/<div class="nav-menu" id="nav-menu">(.*?)<\/div>/s', $html, $menu);

    preg_match_all('/<a href="([^"]+)"([^>]*)>(.*?)<\/a>/s', $nav[1], $navItems, PREG_SET_ORDER);
    preg_match_all('/<a href="([^"]+)"([^>]*)>(.*?)<\/a>/s', $menu[1], $menuItems, PREG_SET_ORDER);

    $navHrefs = array_column($navItems, 1);
    $menuHrefs = array_column($menuItems, 1);
    $menuLabels = array_map(fn ($item) => trim(str_replace('→', '', strip_tags($item[3]))), $menuItems);

    expect($navHrefs)->toHaveCount(6)
        ->and(array_unique($navHrefs))->toHaveCount(6)
        ->and(array_unique($menuHrefs))->toHaveCount(count($menuHrefs))
        ->and(array_unique($menuLabels))->toHaveCount(count($menuLabels));

    $duplicates = array_filter($menuItems, fn ($item) => in_array($item[1], $navHrefs, true));
    expect(array_column($duplicates, 1))->toEqualCanonicalizing($navHrefs);
    foreach ($duplicates as $item) {
        expect($item[2])->toContain('nav-menu-dup');
    }

    $others = array_filter($menuItems, fn ($item) => ! in_array($item[1], $navHrefs, true));
    expect(array_column($others, 2))->each->not->toContain('nav-menu-dup');

    expect($menuLabels)->toContain('About us')
        ->and(array_column($others, 1))->toContain(route('public.about'))
        ->and(array_column($others, 1))->toContain(
            route('public.legal', ['page' => 'terms']),
            route('public.legal', ['page' => 'privacy']),
            route('public.legal', ['page' => 'subscription-policy']),
            route('public.legal', ['page' => 'cookies']),
            route('public.legal', ['page' => 'acceptable-use']),
        );
});

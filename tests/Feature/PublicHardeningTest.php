<?php

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Models\User;
use Database\Seeders\PublicSiteSeeder;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

uses(DatabaseMigrations::class);

const HARDENING_PER_UNIT_MIGRATION = 'database/migrations/2026_12_26_000006_add_per_unit_pricing_to_subscription_plans.php';

const HARDENING_PER_UNIT_COLUMNS = [
    'included_units',
    'extra_unit_monthly_price_npr',
    'extra_unit_yearly_price_npr',
    'stripe_extra_unit_monthly_price_id',
    'stripe_extra_unit_yearly_price_id',
];

test('subscription plans carry per-unit pricing after seeding', function () {
    $this->seed(PublicSiteSeeder::class);

    $portfolio = SubscriptionPlan::where('slug', 'portfolio')->firstOrFail();

    expect($portfolio->included_units)->toBe(25)
        ->and($portfolio->extra_unit_monthly_price_npr)->toBe(75)
        ->and($portfolio->extra_unit_yearly_price_npr)->toBe(750)
        ->and($portfolio->features)->toContain('No unit limit, 25 included')
        ->and($portfolio->features)->not->toContain('Unlimited units');

    $others = SubscriptionPlan::where('slug', '!=', 'portfolio')->get();

    expect($others->count())->toBeGreaterThan(0);

    $others->each(function (SubscriptionPlan $plan) {
        expect($plan->included_units)->toBeNull()
            ->and($plan->extra_unit_monthly_price_npr)->toBeNull()
            ->and($plan->extra_unit_yearly_price_npr)->toBeNull();
    });
});

test('the per-unit pricing migration backfills portfolio and rolls back its columns', function () {
    expect(Artisan::call('migrate:rollback', ['--path' => [HARDENING_PER_UNIT_MIGRATION]]))->toBe(0);

    foreach (HARDENING_PER_UNIT_COLUMNS as $column) {
        expect(Schema::hasColumn('subscription_plans', $column))->toBeFalse();
    }

    DB::table('subscription_plans')->insert([
        'name' => 'Portfolio',
        'slug' => 'portfolio',
        'description' => 'Existing portfolio row',
        'monthly_price_npr' => 1500,
        'yearly_price_npr' => 15000,
        'max_storage_mb' => 500,
        'features' => json_encode(['Existing feature']),
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 3,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(Artisan::call('migrate', ['--path' => [HARDENING_PER_UNIT_MIGRATION]]))->toBe(0);

    $portfolio = DB::table('subscription_plans')->where('slug', 'portfolio')->first();

    expect($portfolio->included_units)->toBe(25)
        ->and($portfolio->extra_unit_monthly_price_npr)->toBe(75)
        ->and($portfolio->extra_unit_yearly_price_npr)->toBe(750);

    expect(Artisan::call('migrate:rollback', ['--path' => [HARDENING_PER_UNIT_MIGRATION]]))->toBe(0);

    foreach (HARDENING_PER_UNIT_COLUMNS as $column) {
        expect(Schema::hasColumn('subscription_plans', $column))->toBeFalse();
    }
});

test('SupportTicket create ignores user, assignment, status, notes and resolution attributes', function () {
    $user = User::factory()->create();

    $ticket = SupportTicket::create([
        'reference_code' => SupportTicket::generateReferenceCode(),
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
        'user_id' => $user->id,
        'assigned_to' => $user->id,
        'status' => 'closed',
        'internal_notes' => 'Staff only note',
        'resolved_at' => now(),
    ]);

    $ticket->refresh();

    expect($ticket->status)->toBe('open')
        ->and($ticket->user_id)->toBeNull()
        ->and($ticket->assigned_to)->toBeNull()
        ->and($ticket->internal_notes)->toBeNull()
        ->and($ticket->resolved_at)->toBeNull();
});

test('contact fields reject invalid UTF-8 as JSON and create no ticket', function () {
    $invalid = "abc\xB1\x31 long enough text";
    $valid = [
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ];

    foreach (['name', 'email', 'category', 'subject', 'message'] as $field) {
        $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('public.contact.store'), [...$valid, $field => $invalid])
            ->assertStatus(422);
    }

    expect(SupportTicket::count())->toBe(0);
});

test('an unknown contact field with invalid UTF-8 returns 422 and creates no ticket', function () {
    $invalid = "abc\xB1\x31 long enough text";
    $valid = [
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ];

    $this->withHeaders(['Accept' => 'application/json'])
        ->post(route('public.contact.store'), [...$valid, 'unexpected_field' => $invalid])
        ->assertStatus(422);

    expect(SupportTicket::count())->toBe(0);
});

test('a plain HTML contact post with invalid UTF-8 redirects with errors and encodable old input', function () {
    $invalid = "abc\xB1\x31 long enough text";

    $response = $this->post(route('public.contact.store'), [
        'name' => $invalid,
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors('name');

    expect(session()->getOldInput('name'))->toBe(mb_scrub($invalid, 'UTF-8'))
        ->and(request()->input('name'))->toBe(mb_scrub($invalid, 'UTF-8'))
        ->and(SupportTicket::count())->toBe(0);
});

test('array contact values containing invalid UTF-8 return 422 and create no ticket', function () {
    $invalid = "abc\xB1\x31 long enough text";
    $valid = [
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ];

    foreach (['name', 'email', 'category', 'subject', 'message'] as $field) {
        $this->withHeaders(['Accept' => 'application/json'])
            ->post(route('public.contact.store'), [...$valid, $field => [$invalid]])
            ->assertStatus(422);
    }

    expect(SupportTicket::count())->toBe(0);
});

test('reseeding after deleting rows recreates nothing and keeps counts', function () {
    $counts = fn () => [
        'subscription_plans' => DB::table('subscription_plans')->count(),
        'faqs' => DB::table('faqs')->count(),
        'announcements' => DB::table('announcements')->count(),
        'system_settings' => DB::table('system_settings')->count(),
    ];

    $this->seed(PublicSiteSeeder::class);

    $deletedFaqId = Faq::query()->orderBy('id')->value('id');
    $renamedFaqId = Faq::query()->orderBy('id')->skip(1)->value('id');
    $deletedAnnouncementId = Announcement::query()->orderBy('id')->value('id');
    $deletedPlanId = SubscriptionPlan::query()->orderBy('id')->value('id');

    DB::table('faqs')->where('id', $deletedFaqId)->delete();
    DB::table('faqs')->where('id', $renamedFaqId)->update(['question' => 'Edited question']);
    DB::table('announcements')->where('id', $deletedAnnouncementId)->delete();
    DB::table('system_settings')->where('key', 'platform_name')->delete();
    DB::table('subscription_plans')->where('id', $deletedPlanId)->delete();

    $afterDeletes = $counts();

    $this->seed(PublicSiteSeeder::class);

    expect($counts())->toBe($afterDeletes)
        ->and(DB::table('faqs')->where('id', $deletedFaqId)->exists())->toBeFalse()
        ->and(DB::table('announcements')->where('id', $deletedAnnouncementId)->exists())->toBeFalse()
        ->and(DB::table('system_settings')->where('key', 'platform_name')->exists())->toBeFalse()
        ->and(DB::table('subscription_plans')->where('id', $deletedPlanId)->exists())->toBeFalse()
        ->and(DB::table('faqs')->where('question', 'Edited question')->exists())->toBeTrue();
});

test('seeding into an emptied FAQ table restores the FAQs and leaves other tables unchanged', function () {
    $otherCounts = fn () => [
        'subscription_plans' => DB::table('subscription_plans')->count(),
        'announcements' => DB::table('announcements')->count(),
        'system_settings' => DB::table('system_settings')->count(),
    ];

    $this->seed(PublicSiteSeeder::class);

    $faqCount = DB::table('faqs')->count();
    $before = $otherCounts();

    DB::table('faqs')->delete();

    expect(DB::table('faqs')->count())->toBe(0);

    $this->seed(PublicSiteSeeder::class);

    expect(DB::table('faqs')->count())->toBe($faqCount)
        ->and($otherCounts())->toBe($before);
});

test('the seeded support_phone setting is an empty string', function () {
    $this->seed(PublicSiteSeeder::class);

    expect(DB::table('system_settings')->where('key', 'support_phone')->value('value'))->toBe('');
});

test('robots.txt is served as plain text and no static robots file exists', function () {
    $response = $this->get('/robots.txt');

    $response->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('text/plain')
        ->and($response->getContent())->toContain('User-agent: *')
        ->and($response->getContent())->toContain('Disallow:')
        ->and($response->getContent())->toContain('Sitemap: '.url('/sitemap.xml'))
        ->and(file_exists(public_path('robots.txt')))->toBeFalse();
});

test('an unknown page renders the themed 404 page', function () {
    $response = $this->get('/no-such-page');

    $response->assertNotFound();

    expect($response->getContent())->toContain('nrn.theme')
        ->and($response->getContent())->toContain('id="site-header"');
});

test('forwarded client IPs are trusted only from proxies listed in TRUSTED_PROXIES', function () {
    $registerIpRoute = fn () => Route::get('/hardening-client-ip', fn () => request()->ip());

    $requestFromProxy = fn () => $this
        ->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
        ->withHeader('X-Forwarded-For', '203.0.113.9')
        ->get('/hardening-client-ip');

    // Boots again with the given value. The fresh env repository keeps the local env file
    // from overwriting it, so the result does not depend on what that file holds.
    $bootWithProxies = function (string $proxies) use ($registerIpRoute) {
        $_ENV['TRUSTED_PROXIES'] = $proxies;
        $_SERVER['TRUSTED_PROXIES'] = $proxies;
        putenv("TRUSTED_PROXIES={$proxies}");
        Env::enablePutenv();

        $this->refreshApplication();
        $registerIpRoute();
    };

    try {
        $bootWithProxies('');

        $untrusted = $requestFromProxy();
        $untrusted->assertOk();
        expect($untrusted->getContent())->toBe('10.0.0.1');

        $bootWithProxies('10.0.0.1');

        $trusted = $requestFromProxy();
        $trusted->assertOk();
        expect($trusted->getContent())->toBe('203.0.113.9');
    } finally {
        unset($_ENV['TRUSTED_PROXIES'], $_SERVER['TRUSTED_PROXIES']);
        putenv('TRUSTED_PROXIES');
        Env::enablePutenv();
    }
});

test('a huge announcements page number shows the last page', function () {
    for ($i = 1; $i <= 11; $i++) {
        Announcement::create([
            'title' => "Paged notice {$i}",
            'body' => "Body for paged notice {$i}",
            'type' => 'general',
            'audience' => 'public',
            'is_active' => true,
            'published_at' => now()->subHours($i),
            'expires_at' => null,
        ]);
    }

    $this->get('/announcements?page=9223372036854775807')
        ->assertOk()
        ->assertSee('Paged notice 11')
        ->assertDontSee('Paged notice 10');
});

test('an empty announcements list still returns 200 for a huge page number', function () {
    $this->get('/announcements?page=9223372036854775807')->assertOk();
});

test('a withdrawn notice is gone from the home and announcements pages despite a stale cache entry', function () {
    $announcement = Announcement::create([
        'title' => 'Withdrawn notice',
        'body' => 'Body for withdrawn notice',
        'type' => 'general',
        'audience' => 'public',
        'is_active' => true,
        'published_at' => now()->subHour(),
        'expires_at' => null,
    ]);

    $stale = [$announcement->fresh()->getAttributes()];

    DB::table('announcements')->where('id', $announcement->id)->update(['audience' => 'owners']);

    Cache::put('public.announcements.active', $stale, 600);

    $this->get('/')->assertOk()->assertDontSee('Withdrawn notice');
    $this->get('/announcements')->assertOk()->assertDontSee('Withdrawn notice');
});

test('legal pages send Vary Accept on HTML and JSON responses', function () {
    $this->get('/legal/privacy')
        ->assertOk()
        ->assertHeader('Vary', 'Accept');

    $this->getJson('/legal/privacy')
        ->assertOk()
        ->assertHeader('Vary', 'Accept');
});

test('trusted hosts are limited to the APP_URL host and its subdomains', function () {
    config(['app.url' => 'https://nrn.example.test']);

    expect(app(Kernel::class)->hasMiddleware(TrustHosts::class))->toBeTrue();

    $patterns = array_filter((new TrustHosts(app()))->hosts());

    expect($patterns)->toHaveCount(1);

    $matches = fn (string $host) => preg_match('{'.array_values($patterns)[0].'}i', $host) === 1;

    expect($matches('nrn.example.test'))->toBeTrue()
        ->and($matches('www.nrn.example.test'))->toBeTrue()
        ->and($matches('evil.test'))->toBeFalse()
        ->and($matches('nrn.example.test.evil.test'))->toBeFalse();
});

test('the privacy policy discloses the IP address and user agent kept by sessions', function () {
    $this->get('/legal/privacy')
        ->assertOk()
        ->assertSee('IP address and browser user agent');
});

test('the plan model rejects partial or conflicting per-unit pricing', function (array $overrides) {
    expect(fn () => SubscriptionPlan::factory()->create(['max_units' => null, ...$overrides]))
        ->toThrow(InvalidArgumentException::class);

    expect(SubscriptionPlan::count())->toBe(0);
})->with([
    'included units only' => [['included_units' => 25]],
    'extra unit prices without included units' => [['extra_unit_monthly_price_npr' => 75, 'extra_unit_yearly_price_npr' => 750]],
    'all three per-unit fields with max_units' => [['max_units' => 30, 'included_units' => 25, 'extra_unit_monthly_price_npr' => 75, 'extra_unit_yearly_price_npr' => 750]],
]);

test('the plan model saves the full per-unit pricing set when max_units is null', function () {
    SubscriptionPlan::factory()->create([
        'max_units' => null,
        'included_units' => 25,
        'extra_unit_monthly_price_npr' => 75,
        'extra_unit_yearly_price_npr' => 750,
    ]);

    expect(SubscriptionPlan::count())->toBe(1);
});

test('the database CHECK rejects partial or conflicting per-unit pricing', function (array $overrides) {
    $id = SubscriptionPlan::factory()->create([
        'max_units' => null,
        'included_units' => null,
        'extra_unit_monthly_price_npr' => null,
        'extra_unit_yearly_price_npr' => null,
    ])->id;

    expect(fn () => DB::table('subscription_plans')->where('id', $id)->update($overrides))
        ->toThrow(QueryException::class);
})->with([
    'included units only' => [['included_units' => 25]],
    'extra unit prices without included units' => [['extra_unit_monthly_price_npr' => 75, 'extra_unit_yearly_price_npr' => 750]],
    'all three per-unit fields with max_units' => [['max_units' => 30, 'included_units' => 25, 'extra_unit_monthly_price_npr' => 75, 'extra_unit_yearly_price_npr' => 750]],
]);

test('seeding restores a row that another writer inserted after the existence check', function (string $table, string $column, string $value) {
    $this->seed(PublicSiteSeeder::class);

    $row = (array) DB::table($table)->where($column, $value)->first();
    unset($row['id']);

    $count = DB::table($table)->count();

    DB::table($table)->delete();

    $done = false;

    DB::listen(function ($query) use (&$done, $table, $row) {
        if (! $done && str_contains($query->sql, 'exists') && str_contains($query->sql, $table)) {
            $done = true;
            DB::table($table)->insert($row);
        }
    });

    $this->seed(PublicSiteSeeder::class);

    expect($done)->toBeTrue()
        ->and(DB::table($table)->count())->toBe($count)
        ->and(DB::table($table)->where($column, $value)->count())->toBe(1);
})->with([
    'subscription plan' => ['subscription_plans', 'slug', 'starter'],
    'faq' => ['faqs', 'question', 'What is NRN Connect?'],
    'announcement' => ['announcements', 'title', 'Welcome to NRN Connect'],
    'system setting' => ['system_settings', 'key', 'platform_name'],
]);

test('creating a plan inside a transaction clears the public plans cache after commit', function () {
    DB::transaction(function () {
        SubscriptionPlan::factory()->create();
        Cache::put(SubscriptionPlan::PUBLIC_CACHE_KEY, ['stale'], 600);
    });

    expect(Cache::has(SubscriptionPlan::PUBLIC_CACHE_KEY))->toBeFalse();
});

test('creating an FAQ inside a transaction clears the public FAQ cache after commit', function () {
    DB::transaction(function () {
        Faq::factory()->create();
        Cache::put(Faq::PUBLIC_CACHE_KEY, ['stale'], 600);
    });

    expect(Cache::has(Faq::PUBLIC_CACHE_KEY))->toBeFalse();
});

test('saving a setting inside a transaction clears its cached value after commit', function () {
    DB::transaction(function () {
        SystemSetting::setValue('support_email', 'a@example.test');
        Cache::put('system_setting:support_email', ['found' => true, 'value' => 'stale'], 600);
    });

    expect(Cache::has('system_setting:support_email'))->toBeFalse();
});

test('seeding inside a transaction clears the cached platform name after commit', function () {
    DB::transaction(function () {
        $this->seed(PublicSiteSeeder::class);
        Cache::put('system_setting:platform_name', ['found' => false, 'value' => null], 600);
    });

    expect(Cache::has('system_setting:platform_name'))->toBeFalse();
});

test('the per-unit migration re-run leaves an edited support phone unchanged', function (string $before, string $after) {
    expect(Artisan::call('migrate:rollback', ['--path' => [HARDENING_PER_UNIT_MIGRATION]]))->toBe(0);

    DB::table('system_settings')->insert([
        'key' => 'support_phone',
        'value' => $before,
        'group' => 'general',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(Artisan::call('migrate', ['--path' => [HARDENING_PER_UNIT_MIGRATION]]))->toBe(0);

    expect(DB::table('system_settings')->where('key', 'support_phone')->value('value'))->toBe($after);
})->with([
    'placeholder is cleared' => ['+977-01-5550100', ''],
    'edited number is kept' => ['+977-01-4000000', '+977-01-4000000'],
]);

test('an undecodable JSON body returns 422 even when the query fields are valid', function (string $body) {
    $query = http_build_query([
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ]);

    $this->call('POST', route('public.contact.store').'?'.$query, [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ], $body)
        ->assertStatus(422)
        ->assertJsonValidationErrors('body');

    expect(SupportTicket::count())->toBe(0);

    $this->call('POST', route('public.contact.store').'?'.$query, [], [], [], [
        'CONTENT_TYPE' => 'application/json',
    ], $body)
        ->assertStatus(422);

    expect(SupportTicket::count())->toBe(0);
})->with([
    'invalid UTF-8 in well-formed JSON' => ["{\"name\": \"\xB1\x31\"}"],
    'broken syntax with valid UTF-8' => ['{"name": "Test Owner"'],
]);

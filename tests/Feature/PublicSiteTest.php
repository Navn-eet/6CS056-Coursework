<?php

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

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

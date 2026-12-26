<?php

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\SubscriptionPlan;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Support\SafeCache;
use Database\Seeders\PublicSiteSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(DatabaseMigrations::class);

function supportTicketAttributes(): array
{
    return [
        'name' => 'Test Owner',
        'email' => 'owner@example.test',
        'category' => 'general',
        'subject' => 'Question about plans',
        'message' => 'Which plan fits a single flat?',
    ];
}

test('the public data migrations roll back and migrate again cleanly', function () {
    $tables = ['subscription_plans', 'faqs', 'announcements', 'support_tickets', 'system_settings'];

    $columns = [
        'included_units',
        'extra_unit_monthly_price_npr',
        'extra_unit_yearly_price_npr',
        'stripe_extra_unit_monthly_price_id',
        'stripe_extra_unit_yearly_price_id',
    ];

    $paths = [
        'database/migrations/2026_12_26_000001_create_subscription_plans_table.php',
        'database/migrations/2026_12_26_000002_create_faqs_table.php',
        'database/migrations/2026_12_26_000003_create_announcements_table.php',
        'database/migrations/2026_12_26_000004_create_support_tickets_table.php',
        'database/migrations/2026_12_26_000005_create_system_settings_table.php',
        'database/migrations/2026_12_26_000006_add_per_unit_pricing_to_subscription_plans.php',
    ];

    expect(Artisan::call('migrate:fresh', ['--path' => [
        'database/migrations/0001_01_01_000000_create_users_table.php',
        'database/migrations/0001_01_01_000001_create_cache_table.php',
        'database/migrations/0001_01_01_000002_create_jobs_table.php',
        ...$paths,
    ]]))->toBe(0);

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    expect(Artisan::call('migrate:rollback', ['--path' => $paths]))->toBe(0);

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeFalse();
    }

    expect(Schema::hasTable('users'))->toBeTrue()
        ->and(Artisan::call('migrate', ['--path' => $paths]))->toBe(0);

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    foreach ($columns as $column) {
        expect(Schema::hasColumn('subscription_plans', $column))->toBeTrue();
    }
});

test('running PublicSiteSeeder twice keeps counts and preserves edited values', function () {
    $counts = fn () => [
        'subscription_plans' => DB::table('subscription_plans')->count(),
        'faqs' => DB::table('faqs')->count(),
        'announcements' => DB::table('announcements')->count(),
        'system_settings' => DB::table('system_settings')->count(),
    ];

    $this->seed(PublicSiteSeeder::class);
    $first = $counts();

    SystemSetting::setValue('platform_name', 'Edited Platform');

    $announcement = Announcement::query()->firstOrFail();
    DB::table('announcements')->where('id', $announcement->id)->update(['published_at' => '2026-01-15 10:00:00']);

    $this->seed(PublicSiteSeeder::class);

    expect($counts())->toBe($first)
        ->and(DB::table('system_settings')->where('key', 'platform_name')->value('value'))->toBe('Edited Platform')
        ->and(DB::table('announcements')->where('id', $announcement->id)->value('published_at'))->toBe('2026-01-15 10:00:00')
        ->and(SubscriptionPlan::active()->count())->toBe(3)
        ->and(Faq::count())->toBeGreaterThanOrEqual(10)
        ->and(Faq::query()->distinct()->pluck('category')->sort()->values()->all())->toBe([
            'general',
            'maintenance',
            'properties',
            'registration',
            'rent',
            'security',
            'subscription',
        ])
        ->and(Faq::where('category', 'rent')->where('answer', 'like', '%outside the NRN Connect platform%')->exists())->toBeTrue()
        ->and(Faq::where('category', 'rent')->where('answer', 'like', '%proof of payment%')->exists())->toBeTrue();
});

test('grouped FAQ search excludes inactive and other-category matches', function () {
    $term = 'lanternprobe';

    $active = Faq::factory()->create([
        'category' => 'rent',
        'is_active' => true,
        'question' => 'Active rent question',
        'answer' => "Active answer mentions {$term}.",
    ]);

    Faq::factory()->create([
        'category' => 'rent',
        'is_active' => false,
        'question' => 'Inactive rent question',
        'answer' => "Inactive answer mentions {$term}.",
    ]);

    Faq::factory()->create([
        'category' => 'maintenance',
        'is_active' => true,
        'question' => 'Maintenance question',
        'answer' => "Maintenance answer mentions {$term}.",
    ]);

    expect(Faq::active()->category('rent')->search($term)->pluck('id')->all())->toEqual([$active->id]);
});

test('visiblePublic returns only public, active, published and unexpired announcements', function () {
    $openEnded = Announcement::factory()->create([
        'title' => 'Open ended notice',
        'published_at' => now()->subDay(),
        'expires_at' => null,
    ]);

    $expiresLater = Announcement::factory()->create([
        'title' => 'Notice expiring later',
        'published_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);

    Announcement::factory()->create([
        'title' => 'Expired notice',
        'published_at' => now()->subDays(2),
        'expires_at' => now()->subMinute(),
    ]);

    // These carry a future expiry so an ungrouped expiry check would let them through.
    Announcement::factory()->create([
        'title' => 'Future notice',
        'published_at' => now()->addDay(),
        'expires_at' => now()->addDays(2),
    ]);

    Announcement::factory()->create([
        'title' => 'Inactive notice',
        'is_active' => false,
        'published_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);

    Announcement::factory()->create([
        'title' => 'Tenant only notice',
        'audience' => 'tenant',
        'published_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);

    Announcement::factory()->create([
        'title' => 'Unpublished notice',
        'published_at' => null,
        'expires_at' => now()->addDay(),
    ]);

    expect(Announcement::visiblePublic()->pluck('id')->all())
        ->toEqualCanonicalizing([$openEnded->id, $expiresLater->id]);
});

test('createWithUniqueReference retries after a duplicate reference code', function () {
    SupportTicket::factory()->create(['reference_code' => 'SUP-20260101-AAAAAAAA']);

    $calls = 0;
    $generator = function () use (&$calls) {
        $calls++;

        return $calls === 1 ? 'SUP-20260101-AAAAAAAA' : 'SUP-20260101-BBBBBBBB';
    };

    $ticket = SupportTicket::createWithUniqueReference(supportTicketAttributes(), $generator);

    expect($ticket->reference_code)->toBe('SUP-20260101-BBBBBBBB')
        ->and($calls)->toBe(2)
        ->and(SupportTicket::where('reference_code', 'SUP-20260101-BBBBBBBB')->exists())->toBeTrue();
});

test('createWithUniqueReference throws after six colliding attempts', function () {
    SupportTicket::factory()->create(['reference_code' => 'SUP-20260101-AAAAAAAA']);

    $calls = 0;
    $generator = function () use (&$calls) {
        $calls++;

        return 'SUP-20260101-AAAAAAAA';
    };

    expect(fn () => SupportTicket::createWithUniqueReference(supportTicketAttributes(), $generator))
        ->toThrow(UniqueConstraintViolationException::class)
        ->and($calls)->toBe(6);
});

test('generateReferenceCode matches the SUP-YYYYMMDD-XXXXXXXX format', function () {
    expect(SupportTicket::generateReferenceCode())->toMatch('/^SUP-\d{8}-[A-Z0-9]{8}$/');
});

test('getValue applies the default after lookup and caches the miss', function () {
    SafeCache::forget('system_setting:missing');

    expect(SystemSetting::getValue('missing', 'A'))->toBe('A')
        ->and(SystemSetting::getValue('missing', 'B'))->toBe('B');

    DB::table('system_settings')->insert([
        'key' => 'missing',
        'value' => 'raw',
        'group' => 'general',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(SystemSetting::getValue('missing', 'C'))->toBe('C');

    SystemSetting::setValue('missing', 'v');

    expect(SystemSetting::getValue('missing', 'Z'))->toBe('v');
});

test('setValue replaces the cached value and keeps one row for every spelling of a key', function () {
    SafeCache::forget('system_setting:platform_name');
    SafeCache::forget('system_setting:PLATFORM_NAME');

    SystemSetting::setValue('platform_name', 'Old');

    expect(SystemSetting::getValue('PLATFORM_NAME'))->toBe('Old');

    SystemSetting::setValue('platform_name', 'New');

    expect(SystemSetting::getValue('PLATFORM_NAME'))->toBe('New')
        ->and(SystemSetting::getValue(' Platform_Name '))->toBe('New')
        ->and(DB::table('system_settings')->where('key', 'platform_name')->count())->toBe(1);
});

test('setValue replaces a cached miss', function () {
    SafeCache::forget('system_setting:support_hours');
    SafeCache::forget('system_setting:SUPPORT_HOURS');

    expect(SystemSetting::getValue('SUPPORT_HOURS', 'x'))->toBe('x');

    SystemSetting::setValue('support_hours', '9-5');

    expect(SystemSetting::getValue('SUPPORT_HOURS', 'x'))->toBe('9-5');
});

test('setValue keeps an existing group and gives a new key the general group', function () {
    SystemSetting::setValue('currency_label', 'NPR', 'billing');
    SystemSetting::setValue('currency_label', 'Rs.');

    expect(DB::table('system_settings')->where('key', 'currency_label')->value('group'))->toBe('billing')
        ->and(DB::table('system_settings')->where('key', 'currency_label')->value('value'))->toBe('Rs.');

    SystemSetting::setValue('new_setting_key', 'v');

    expect(DB::table('system_settings')->where('key', 'new_setting_key')->value('group'))->toBe('general');
});

test('duplicate FAQ and announcement rows violate their unique constraints', function () {
    Faq::factory()->create(['category' => 'rent', 'question' => 'Duplicate question']);

    expect(fn () => Faq::factory()->create(['category' => 'rent', 'question' => 'Duplicate question']))
        ->toThrow(UniqueConstraintViolationException::class);

    Announcement::factory()->create(['title' => 'Duplicate notice', 'audience' => 'tenant']);

    expect(fn () => Announcement::factory()->create(['title' => 'Duplicate notice', 'audience' => 'tenant']))
        ->toThrow(UniqueConstraintViolationException::class);
});

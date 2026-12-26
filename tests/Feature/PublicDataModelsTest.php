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

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    $step = DB::table('migrations')->where('migration', '>=', '2026_12_26_000001')->count();

    expect($step)->toBeGreaterThanOrEqual(5)
        ->and(Artisan::call('migrate:rollback', ['--step' => $step]))->toBe(0);

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeFalse();
    }

    expect(Schema::hasTable('users'))->toBeTrue()
        ->and(Artisan::call('migrate'))->toBe(0);

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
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

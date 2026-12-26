<?php

use App\Support\SafeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('home page returns 200 with the default test configuration', function () {
    $this->get('/')->assertOk();
});

test('home page persists a session in the database', function () {
    expect(Artisan::call('migrate:fresh', ['--force' => true]))->toBe(0)
        ->and(Schema::hasTable('sessions'))->toBeTrue();

    config([
        'session.driver' => 'database',
        'session.connection' => 'mysql',
        'session.table' => 'sessions',
    ]);

    $this->get('/')->assertOk();

    expect(DB::connection('mysql')->table('sessions')->count())->toBe(1);
});

test('the database guard refuses any other database', function () {
    config(['database.connections.mysql.database' => 'nrn_connect']);
    DB::purge('mysql');

    try {
        expect(fn () => $this->guardTestDatabase())->toThrow(RuntimeException::class);
    } finally {
        config(['database.connections.mysql.database' => 'nrn_connect_test']);
        DB::purge('mysql');
    }
});

test('SafeCache reads the fallback store without calling the loader when the primary store throws', function () {
    config([
        'cache.default' => 'exploding',
        'cache.fallback_store' => 'array',
        'cache.stores.exploding' => ['driver' => 'exploding'],
    ]);

    Cache::extend('exploding', function () {
        throw new RuntimeException('primary store unavailable');
    });

    Cache::store('array')->put('safe-cache-read-key', 'fallback-value', 60);

    $calls = 0;

    $result = SafeCache::remember('safe-cache-read-key', 60, function () use (&$calls) {
        $calls++;

        return 'loader-value';
    });

    expect($result)->toBe('fallback-value')
        ->and($calls)->toBe(0);
});

test('SafeCache writes to the fallback store when the primary store throws and forget clears it', function () {
    config([
        'cache.default' => 'exploding',
        'cache.fallback_store' => 'array',
        'cache.stores.exploding' => ['driver' => 'exploding'],
    ]);

    Cache::extend('exploding', function () {
        throw new RuntimeException('primary store unavailable');
    });

    $result = SafeCache::remember('safe-cache-write-key', 60, fn () => 'written-value');

    expect($result)->toBe('written-value')
        ->and(Cache::store('array')->get('safe-cache-write-key'))->toBe('written-value');

    SafeCache::forget('safe-cache-write-key');

    expect(Cache::store('array')->get('safe-cache-write-key'))->toBeNull();
});

test('SafeCache propagates loader exceptions and calls the loader exactly once', function () {
    config([
        'cache.default' => 'exploding',
        'cache.fallback_store' => 'array',
        'cache.stores.exploding' => ['driver' => 'exploding'],
    ]);

    Cache::extend('exploding', function () {
        throw new RuntimeException('primary store unavailable');
    });

    $calls = 0;

    $run = function () use (&$calls) {
        SafeCache::remember('safe-cache-loader-key', 60, function () use (&$calls) {
            $calls++;

            throw new RuntimeException('loader failed');
        });
    };

    expect($run)->toThrow(RuntimeException::class, 'loader failed')
        ->and($calls)->toBe(1);
});

test('x-form-input renders a label whose target id matches the control', function () {
    $html = Blade::render('<x-form-input name="email" id="email" label="Email" />');

    expect($html)
        ->toMatch('/<label[^>]*for="email"/')
        ->toMatch('/<input[^>]*id="email"/');
});

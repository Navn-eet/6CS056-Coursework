<?php

use App\Support\SafeCache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

test('home page returns 200 with the default test configuration', function () {
    $this->get('/')->assertOk();
});

test('home page boots with the database session driver', function () {
    Artisan::call('migrate:fresh', ['--force' => true]);

    expect(Schema::hasTable('sessions'))->toBeTrue();

    config(['session.driver' => 'database']);

    $this->get('/')->assertOk();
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

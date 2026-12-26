<?php

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case and Database Guard
|--------------------------------------------------------------------------
|
| Feature tests boot the Laravel application through the shared TestCase.
| The guard runs before any test body, so no migration or refresh can reach
| the main application database (nrn_connect).
|
*/

pest()->extend(TestCase::class)
    ->beforeEach(function () {
        expect(config('database.default'))->toBe('mysql');
        expect(DB::connection()->getDatabaseName())->toBe('nrn_connect_test');
    })
    ->in('Feature');

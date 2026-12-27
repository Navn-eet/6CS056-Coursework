<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Runs after the application boots and before Laravel applies database
     * traits, so no migration or refresh can reach another database.
     */
    protected function setUpTraits()
    {
        $this->guardTestDatabase();

        return parent::setUpTraits();
    }

    protected function guardTestDatabase(): void
    {
        $connection = config('database.default');

        if ($connection !== 'mysql' || DB::connection()->getDatabaseName() !== 'nrn_connect_test') {
            throw new RuntimeException('Tests may only run against the nrn_connect_test MySQL database.');
        }
    }
}

<?php

use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| Feature tests boot the application through the shared TestCase, which
| refuses to run against anything but the isolated test database.
|
*/

pest()->extend(TestCase::class)->in('Feature');

<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Safety net: never let a test run (and RefreshDatabase wipe) a real database.
        if (config('database.default') !== 'sqlite') {
            $this->fail('Tests must run on the in-memory sqlite connection (see phpunit.xml).');
        }
    }
}

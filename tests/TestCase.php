<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:' || config('cache.default') !== 'array') {
            throw new \RuntimeException('Tests require isolated SQLite and array cache.');
        }

        return $app;
    }
}

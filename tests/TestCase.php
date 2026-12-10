<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tests rebuild the database they are connected to, so they must never reach real data.
     * Only in-memory SQLite or a database whose name ends in "_test" is allowed.
     *
     * @return array<class-string, class-string>
     */
    protected function setUpTraits(): array
    {
        $connection = config('database.default');
        $database = (string) config("database.connections.$connection.database");

        if ($database !== ':memory:' && ! str_ends_with($database, '_test')) {
            throw new RuntimeException("Refusing to run tests against the \"$database\" database on the \"$connection\" connection.");
        }

        return parent::setUpTraits();
    }
}

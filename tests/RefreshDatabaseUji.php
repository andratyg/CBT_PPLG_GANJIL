<?php

namespace Tests;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * LazilyRefreshDatabase dengan pengaman: refresh mengosongkan database,
 * jadi hanya boleh jalan di SQLite memori atau database bernama *_test.
 */
trait RefreshDatabaseUji
{
    use LazilyRefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $nama = DB::connection()->getDatabaseName();

        if ($nama !== ':memory:' && !str_ends_with($nama, '_test')) {
            throw new RuntimeException("Test hanya boleh me-refresh database uji (*_test), bukan [{$nama}].");
        }
    }
}

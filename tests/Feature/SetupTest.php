<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SetupTest extends TestCase
{
    public function test_environment_is_testing(): void
    {
        $this->assertTrue(App::environment('testing'));
    }

    public function test_connected_to_testing_database(): void
    {
        $pdo = DB::connection()->getPdo();
        $this->assertNotNull($pdo);

        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
    }
}
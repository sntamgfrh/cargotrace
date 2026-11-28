<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Isolated credential used only by the automated test environment.
        config(['cargotrace.demo_password' => 'TestOnly-CargoTrace-2026!']);
    }
}

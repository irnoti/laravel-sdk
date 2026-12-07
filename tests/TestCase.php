<?php

namespace Irnoti\Laravel\Tests;

use Irnoti\Laravel\IrnotiServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [IrnotiServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('irnoti.base_url', 'https://irnoti.test');
        $app['config']->set('irnoti.key', 'irn_test_key');
        $app['config']->set('irnoti.retries', 1);
    }
}

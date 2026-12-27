<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\SoftwareLicenses\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\SoftwareLicenses\Facades\SoftwareLicenses;
use HiTechCloud\Laravel\SoftwareLicenses\SoftwareLicensesServiceProvider;
use HiTechCloud\SoftwareLicenses\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\SoftwareLicenses\SoftwareLicensesClient::class);
        SoftwareLicenses::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, SoftwareLicensesServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudSoftwareLicenses' => SoftwareLicenses::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-software-licenses.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-software-licenses.key', 'test_key');
    }
}

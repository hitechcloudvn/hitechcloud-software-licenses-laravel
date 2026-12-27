<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\SoftwareLicenses;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\SoftwareLicenses\SoftwareLicensesClient;
use HiTechCloud\SoftwareLicenses\HttpSender;

/** Registers the HiTechCloud Software Licenses client, facade alias, commands. */
final class SoftwareLicensesServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-software-licenses';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-software-licenses.php';
    }

    protected function clientClass(): string
    {
        return SoftwareLicensesClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/software-licenses-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new SoftwareLicensesClient($options);
    }
}

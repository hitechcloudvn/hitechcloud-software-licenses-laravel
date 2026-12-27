<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\SoftwareLicenses\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Software Licenses endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/openproviderlicenses/details', 'openProviderLicenses->details()', ''],
        ['GET', '/service/{id}/openproviderlicenses/key', 'openProviderLicenses->key()', ''],
        ['GET', '/service/{id}/licensing/status', 'softwareLicensing->status()', ''],
        ['GET', '/service/{id}/licensing/details', 'softwareLicensing->details2()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:software-licenses:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Software Licenses API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudSoftwareLicenses::client()->...');

        return self::SUCCESS;
    }
}

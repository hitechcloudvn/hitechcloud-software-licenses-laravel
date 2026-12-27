<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\SoftwareLicenses\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\SoftwareLicenses\SoftwareLicensesClient.
 *
 * @property-read \HiTechCloud\SoftwareLicenses\Resources\ServicesResource $services
 * @property-read \HiTechCloud\SoftwareLicenses\Resources\OpenProviderLicensesResource $openProviderLicenses
 * @property-read \HiTechCloud\SoftwareLicenses\Resources\SoftwareLicensingResource $softwareLicensing
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\SoftwareLicenses\SoftwareLicensesClient
 */
final class SoftwareLicenses extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-software-licenses';
    }

    /** The underlying client, for resource access: SoftwareLicenses::client()->services->... */
    public static function client(): \HiTechCloud\SoftwareLicenses\SoftwareLicensesClient
    {
        /** @var \HiTechCloud\SoftwareLicenses\SoftwareLicensesClient */
        return static::getFacadeRoot();
    }
}

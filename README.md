<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Software Licenses for Laravel: Licence status, details and keys inside a Laravel hosting panel"></p>

# HiTechCloud Software Licenses for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Software Licenses. It registers the PHP client `hitechcloud/software-licenses-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-software-licenses-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-software-licenses-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Status; Details; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-software-licenses-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-software-licenses-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/software-licenses-laravel)](https://packagist.org/packages/hitechcloud/software-licenses-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/software-licenses-sdk`](https://github.com/hitechcloudvn/hitechcloud-software-licenses-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/software-licenses-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/software-licenses-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-software-licenses-config
```

The service provider and the `HiTechCloudSoftwareLicenses` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-software-licenses.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\SoftwareLicenses\SoftwareLicensesClient;
use HiTechCloud\Laravel\SoftwareLicenses\Facades\SoftwareLicenses;

$result = SoftwareLicenses::client()->services->service();

// or inject the client
public function show(SoftwareLicensesClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\SoftwareLicenses\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `openProviderLicenses` | 2 | License Details; License Key |
| `softwareLicensing` | 2 | License Status; License Details |

Each group is a property of the client, for example `SoftwareLicenses::client()->services`. `php artisan hitechcloud:software-licenses:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-software-licenses-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:software-licenses:ping        # check configuration and connectivity
php artisan hitechcloud:software-licenses:endpoints   # list the 13 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\SoftwareLicenses\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
